<?php

declare(strict_types=1);

namespace App\DAL;

use App\DAL\Interfaces\ITerapeuticaDAL;
use App\Exception\DataAccessException;
use App\Model\Enums\EstadoTerapeutica;
use App\Model\Enums\Forma;
use App\Model\Enums\TipoTerapeutica;
use App\Model\Enums\ViaToma;
use App\Model\HorarioToma;
use App\Model\OpcaoMedicamento;
use App\Model\Terapeutica;
use PDOException;
use PDOStatement;

/**
 * Lê e grava as terapêuticas na base de dados.
 */
final class TerapeuticaDAL implements ITerapeuticaDAL
{
    private const SELECT_TERAPEUTICAS =
        'SELECT terapeutica.*, utente.nome AS nome_utente, medicamento.nome, medicamento.principio_ativo,
                medicamento.marca, medicamento.dose, medicamento.via_toma, medicamento.forma
           FROM terapeutica
           JOIN utente ON utente.id_utente = terapeutica.id_utente
           JOIN medicamento ON medicamento.id_medicamento = terapeutica.id_medicamento
          WHERE utente.id_lar = ? AND utente.ativo = TRUE';

    public function listarUtentes(int $idLar): array
    {
        $comando = $this->executar(
            'SELECT id_utente, nome, quarto FROM utente WHERE id_lar = ? AND ativo = TRUE ORDER BY nome',
            [$idLar]
        );

        $utentes = [];
        foreach ($comando->fetchAll() as $linha) {
            $quarto = $linha['quarto'] === null ? '' : " (quarto {$linha['quarto']})";
            $utentes[$linha['id_utente']] = $linha['nome'] . $quarto;
        }
        return $utentes;
    }

    public function listarMedicamentos(): array
    {
        $comando = $this->executar('SELECT * FROM medicamento WHERE ativo = TRUE ORDER BY nome, dose', []);

        $medicamentos = [];
        foreach ($comando->fetchAll() as $linha) {
            $medicamentos[$linha['id_medicamento']] = $this->criarMedicamento($linha);
        }
        return $medicamentos;
    }

    public function existeAtiva(int $idUtente, int $idMedicamento): bool
    {
        $comando = $this->executar(
            "SELECT COUNT(*)
               FROM terapeutica
              WHERE id_utente = ? AND id_medicamento = ? AND estado = 'ATIVA'
                AND (data_fim IS NULL OR data_fim >= CURDATE())",
            [$idUtente, $idMedicamento]
        );
        return $comando->fetchColumn() > 0;
    }

    public function inserir(Terapeutica $terapeutica): int
    {
        $pdo = ConexaoBD::get();
        $pdo->beginTransaction();
        try {
            $this->executar(
                'INSERT INTO terapeutica (id_utente, id_medicamento, id_utilizador, quantidade, tipo,
                                          data_inicio, data_fim, max_tomas_dia, intervalo_min_horas, observacoes)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $terapeutica->idUtente,
                    $terapeutica->idMedicamento,
                    $terapeutica->idUtilizador,
                    $terapeutica->quantidade,
                    $terapeutica->tipo->value,
                    $terapeutica->dataInicio,
                    $terapeutica->dataFim,
                    $terapeutica->maxTomasDia,
                    $terapeutica->intervaloMinHoras,
                    $terapeutica->observacoes,
                ]
            );
            $idTerapeutica = (int) $pdo->lastInsertId();

            $this->inserirHorarios($idTerapeutica, $terapeutica->horarios);
            $pdo->commit();
            return $idTerapeutica;
        } catch (DataAccessException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public function listarDoUtente(int $idUtente, int $idLar): array
    {
        $comando = $this->executar(
            self::SELECT_TERAPEUTICAS . "
                AND utente.id_utente = ?
              ORDER BY FIELD(terapeutica.estado, 'ATIVA', 'SUSPENSA', 'TERMINADA'), medicamento.nome, terapeutica.data_inicio",
            [$idLar, $idUtente]
        );
        return array_map($this->criarTerapeutica(...), $comando->fetchAll());
    }

    public function obter(int $idTerapeutica, int $idLar): ?Terapeutica
    {
        $linha = $this->executar(
            self::SELECT_TERAPEUTICAS . ' AND terapeutica.id_terapeutica = ?',
            [$idLar, $idTerapeutica]
        )->fetch();

        return $linha ? $this->criarTerapeutica($linha) : null;
    }

    public function alterar(Terapeutica $terapeutica): bool
    {
        $pdo = ConexaoBD::get();
        $pdo->beginTransaction();
        try {
            $estado = $this->executar(
                'SELECT estado FROM terapeutica WHERE id_terapeutica = ? FOR UPDATE',
                [$terapeutica->idTerapeutica]
            )->fetchColumn();
            if ($estado === EstadoTerapeutica::TERMINADA->value) {
                $pdo->rollBack();
                return false;
            }
            $this->executar(
                'UPDATE terapeutica
                    SET quantidade = ?, data_fim = ?, max_tomas_dia = ?, intervalo_min_horas = ?, observacoes = ?
                  WHERE id_terapeutica = ?',
                [
                    $terapeutica->quantidade,
                    $terapeutica->dataFim,
                    $terapeutica->maxTomasDia,
                    $terapeutica->intervaloMinHoras,
                    $terapeutica->observacoes,
                    $terapeutica->idTerapeutica,
                ]
            );
            // As tomas guardam a sua própria hora e quantidade, por isso não dependem destas linhas.
            $this->executar('DELETE FROM horario_toma WHERE id_terapeutica = ?', [$terapeutica->idTerapeutica]);
            $this->inserirHorarios($terapeutica->idTerapeutica, $terapeutica->horarios);
            $pdo->commit();
            return true;
        } catch (DataAccessException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public function mudarEstado(Terapeutica $terapeutica, EstadoTerapeutica $novo, string $motivo, ?string $dataFim): bool
    {
        $comando = $this->executar(
            'UPDATE terapeutica SET estado = ?, motivo_estado = ?, data_fim = ? WHERE id_terapeutica = ? AND estado = ?',
            [$novo->value, $motivo, $dataFim, $terapeutica->idTerapeutica, $terapeutica->estado->value]
        );
        return $comando->rowCount() === 1;
    }

    /** @param HorarioToma[] $horarios */
    private function inserirHorarios(int $idTerapeutica, array $horarios): void
    {
        foreach ($horarios as $horario) {
            $this->executar(
                'INSERT INTO horario_toma (id_terapeutica, dia_semana, hora) VALUES (?, ?, ?)',
                [$idTerapeutica, $horario->diaSemana, $horario->hora]
            );
        }
    }

    private function criarTerapeutica(array $linha): Terapeutica
    {
        $terapeutica = new Terapeutica();
        $terapeutica->idTerapeutica = $linha['id_terapeutica'];
        $terapeutica->idUtente = $linha['id_utente'];
        $terapeutica->idMedicamento = $linha['id_medicamento'];
        $terapeutica->idUtilizador = $linha['id_utilizador'];
        $terapeutica->quantidade = (float) $linha['quantidade'];
        $terapeutica->tipo = TipoTerapeutica::from($linha['tipo']);
        $terapeutica->estado = EstadoTerapeutica::from($linha['estado']);
        $terapeutica->motivoEstado = $linha['motivo_estado'];
        $terapeutica->dataInicio = $linha['data_inicio'];
        $terapeutica->dataFim = $linha['data_fim'];
        $terapeutica->maxTomasDia = $linha['max_tomas_dia'];
        $terapeutica->intervaloMinHoras = $linha['intervalo_min_horas'];
        $terapeutica->observacoes = $linha['observacoes'];
        $terapeutica->nomeUtente = $linha['nome_utente'];
        $terapeutica->medicamento = $this->criarMedicamento($linha);

        $horarios = $this->executar(
            'SELECT dia_semana, hora FROM horario_toma WHERE id_terapeutica = ? ORDER BY dia_semana, hora',
            [$terapeutica->idTerapeutica]
        );
        foreach ($horarios->fetchAll() as $horario) {
            $terapeutica->horarios[] = new HorarioToma($horario['dia_semana'], substr($horario['hora'], 0, 5));
        }
        return $terapeutica;
    }

    private function criarMedicamento(array $linha): OpcaoMedicamento
    {
        $medicamento = new OpcaoMedicamento();
        $medicamento->idMedicamento = $linha['id_medicamento'];
        $medicamento->nome = $linha['nome'];
        $medicamento->principioAtivo = $linha['principio_ativo'];
        $medicamento->marca = $linha['marca'];
        $medicamento->dose = $linha['dose'];
        $medicamento->viaToma = ViaToma::from($linha['via_toma']);
        $medicamento->forma = Forma::from($linha['forma']);
        return $medicamento;
    }

    private function executar(string $sql, array $valores): PDOStatement
    {
        try {
            $comando = ConexaoBD::get()->prepare($sql);
            $comando->execute($valores);
            return $comando;
        } catch (PDOException $e) {
            throw new DataAccessException('Erro ao aceder às terapêuticas.', $e->errorInfo[1] ?? 0, $e);
        }
    }
}
