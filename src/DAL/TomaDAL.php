<?php

declare(strict_types=1);

namespace App\DAL;

use App\DAL\Interfaces\ITomaDAL;
use App\Exception\DataAccessException;
use App\Model\Enums\EstadoToma;
use App\Model\Enums\Forma;
use App\Model\Enums\ViaToma;
use App\Model\TerapeuticaSos;
use App\Model\TomaPlano;
use PDO;
use PDOException;
use PDOStatement;
use Throwable;

/**
 * Lê e grava as tomas na base de dados.
 */
final class TomaDAL implements ITomaDAL
{
    private const SELECT_REGISTADAS =
        'SELECT toma.*, terapeutica.observacoes AS indicacoes, terapeutica.id_medicamento, utente.id_utente,
                utente.nome AS nome_utente, utente.ativo AS utente_ativo, medicamento.nome AS nome_medicamento,
                medicamento.dose, medicamento.via_toma, medicamento.forma, utilizador.nome AS nome_tecnico,
                validador.nome AS nome_validador
           FROM toma
           JOIN terapeutica ON terapeutica.id_terapeutica = toma.id_terapeutica
           JOIN utente ON utente.id_utente = terapeutica.id_utente
           JOIN medicamento ON medicamento.id_medicamento = terapeutica.id_medicamento
           JOIN utilizador ON utilizador.id_utilizador = toma.id_utilizador_registo
           LEFT JOIN utilizador AS validador ON validador.id_utilizador = toma.id_utilizador_validacao
          WHERE utente.id_lar = ?';

    public function listarRegistadas(int $idLar, string $dia): array
    {
        $comando = $this->executar(
            self::SELECT_REGISTADAS
            . ' AND toma.data_hora_prevista >= ? AND toma.data_hora_prevista < DATE_ADD(?, INTERVAL 1 DAY)',
            [$idLar, $dia, $dia]
        );

        $tomas = [];
        foreach ($comando->fetchAll() as $linha) {
            $tomas[] = $this->criarRegistada($linha);
        }
        return $tomas;
    }

    public function listarHistorico(int $idUtente, int $idLar, string $de, string $ate): array
    {
        $comando = $this->executar(
            self::SELECT_REGISTADAS
            . ' AND utente.id_utente = ?
                AND toma.data_hora_prevista >= ? AND toma.data_hora_prevista < DATE_ADD(?, INTERVAL 1 DAY)
              ORDER BY toma.data_hora_prevista DESC, medicamento.nome',
            [$idLar, $idUtente, $de, $ate]
        );
        return array_map($this->criarRegistada(...), $comando->fetchAll());
    }

    public function obterRegistada(int $idToma, int $idLar): ?TomaPlano
    {
        $linha = $this->executar(self::SELECT_REGISTADAS . ' AND toma.id_toma = ?', [$idLar, $idToma])->fetch();

        return $linha ? $this->criarRegistada($linha) : null;
    }

    public function listarPendentes(int $idLar, string $dia): array
    {
        // WEEKDAY() começa em 0 na segunda-feira, por isso soma-se 1.
        $comando = $this->executar(
            "SELECT terapeutica.id_terapeutica, terapeutica.quantidade, terapeutica.observacoes AS indicacoes,
                    TIMESTAMP(?, horario_toma.hora) AS data_hora_prevista,
                    utente.id_utente, utente.nome AS nome_utente, terapeutica.id_medicamento,
                    medicamento.nome AS nome_medicamento,
                    medicamento.dose, medicamento.via_toma, medicamento.forma
               FROM terapeutica
               JOIN horario_toma ON horario_toma.id_terapeutica = terapeutica.id_terapeutica
               JOIN utente ON utente.id_utente = terapeutica.id_utente
               JOIN medicamento ON medicamento.id_medicamento = terapeutica.id_medicamento
              WHERE utente.id_lar = ? AND utente.ativo = TRUE
                AND terapeutica.tipo = 'FIXA' AND terapeutica.estado = 'ATIVA'
                AND terapeutica.data_inicio <= ?
                AND (terapeutica.data_fim IS NULL OR terapeutica.data_fim >= ?)
                AND horario_toma.dia_semana = WEEKDAY(?) + 1
                AND NOT EXISTS (SELECT 1 FROM toma
                                 WHERE toma.id_terapeutica = terapeutica.id_terapeutica
                                   AND toma.data_hora_prevista = TIMESTAMP(?, horario_toma.hora))",
            [$dia, $idLar, $dia, $dia, $dia, $dia]
        );

        $tomas = [];
        foreach ($comando->fetchAll() as $linha) {
            $tomas[] = $this->criarToma($linha);
        }
        return $tomas;
    }

    public function inserir(TomaPlano $toma, int $idUtilizador): int
    {
        $this->executar(
            'INSERT INTO toma (id_terapeutica, id_utilizador_registo, data_hora_prevista, data_hora_real, quantidade,
                               estado, sos, motivo, observacoes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $toma->idTerapeutica,
                $idUtilizador,
                $toma->dataHoraPrevista,
                $toma->dataHoraReal,
                $toma->quantidade,
                $toma->estado->value,
                (int) $toma->sos,
                $toma->motivo,
                $toma->observacoes,
            ]
        );
        return (int) ConexaoBD::get()->lastInsertId();
    }

    public function listarTerapeuticasSos(int $idLar, int $idUtente): array
    {
        $comando = $this->executar(
            "SELECT terapeutica.id_terapeutica, terapeutica.quantidade, terapeutica.observacoes AS indicacoes,
                    terapeutica.data_inicio, terapeutica.max_tomas_dia, terapeutica.intervalo_min_horas,
                    NOW() AS data_hora_prevista, utente.id_utente, utente.nome AS nome_utente,
                    terapeutica.id_medicamento, medicamento.nome AS nome_medicamento,
                    medicamento.dose, medicamento.via_toma, medicamento.forma
               FROM terapeutica
               JOIN utente ON utente.id_utente = terapeutica.id_utente
               JOIN medicamento ON medicamento.id_medicamento = terapeutica.id_medicamento
              WHERE utente.id_lar = ? AND utente.id_utente = ? AND utente.ativo = TRUE
                AND terapeutica.tipo = 'SOS' AND terapeutica.estado = 'ATIVA'
                AND terapeutica.data_inicio <= CURDATE()
                AND (terapeutica.data_fim IS NULL OR terapeutica.data_fim >= CURDATE())
              ORDER BY medicamento.nome, medicamento.dose",
            [$idLar, $idUtente]
        );

        $terapeuticas = [];
        foreach ($comando->fetchAll() as $linha) {
            $terapeutica = new TerapeuticaSos();
            $terapeutica->toma = $this->criarToma($linha);
            $terapeutica->toma->sos = true;
            $terapeutica->dataInicio = $linha['data_inicio'];
            $terapeutica->maxTomasDia = $linha['max_tomas_dia'];
            $terapeutica->intervaloMinHoras = $linha['intervalo_min_horas'];
            $terapeuticas[$linha['id_terapeutica']] = $terapeutica;
        }
        return $terapeuticas;
    }

    public function listarHorasSos(int $idTerapeutica, string $desde): array
    {
        return $this->executar(
            'SELECT data_hora_real FROM toma WHERE id_terapeutica = ? AND sos = TRUE AND data_hora_real >= ?',
            [$idTerapeutica, $desde]
        )->fetchAll(PDO::FETCH_COLUMN);
    }

    public function inserirSos(TomaPlano $toma, int $idUtilizador, callable $verificar): int
    {
        $pdo = ConexaoBD::get();
        $pdo->beginTransaction();
        try {
            // Quem chegar a seguir espera aqui e já conta com esta toma.
            $this->executar(
                'SELECT id_terapeutica FROM terapeutica WHERE id_terapeutica = ? FOR UPDATE',
                [$toma->idTerapeutica]
            )->fetchAll();
            $verificar();
            $idToma = $this->inserir($toma, $idUtilizador);
            $pdo->commit();
            return $idToma;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public function validar(int $idToma, int $idUtilizador, callable $descontar): bool
    {
        $pdo = ConexaoBD::get();
        $pdo->beginTransaction();
        try {
            // Marca primeiro: se outro técnico já a validou, não muda nenhuma linha e não se desconta.
            $comando = $this->executar(
                'UPDATE toma
                    SET validada = TRUE, id_utilizador_validacao = ?, data_hora_validacao = NOW()
                  WHERE id_toma = ? AND validada = FALSE',
                [$idUtilizador, $idToma]
            );
            if ($comando->rowCount() === 0) {
                $pdo->rollBack();
                return false;
            }
            $descontar();
            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    private function criarRegistada(array $linha): TomaPlano
    {
        $toma = $this->criarToma($linha);
        $toma->idToma = $linha['id_toma'];
        $toma->utenteAtivo = (bool) $linha['utente_ativo'];
        $toma->estado = EstadoToma::from($linha['estado']);
        $toma->sos = (bool) $linha['sos'];
        $toma->motivo = $linha['motivo'];
        $toma->observacoes = $linha['observacoes'];
        $toma->dataHoraReal = $linha['data_hora_real'];
        $toma->nomeTecnico = $linha['nome_tecnico'];
        $toma->validada = (bool) $linha['validada'];
        $toma->nomeValidador = $linha['nome_validador'];
        return $toma;
    }

    private function criarToma(array $linha): TomaPlano
    {
        $toma = new TomaPlano();
        $toma->idTerapeutica = $linha['id_terapeutica'];
        $toma->dataHoraPrevista = $linha['data_hora_prevista'];
        $toma->idUtente = $linha['id_utente'];
        $toma->nomeUtente = $linha['nome_utente'];
        $toma->idMedicamento = $linha['id_medicamento'];
        $toma->nomeMedicamento = $linha['nome_medicamento'];
        $toma->dose = $linha['dose'];
        $toma->viaToma = ViaToma::from($linha['via_toma']);
        $toma->forma = Forma::from($linha['forma']);
        $toma->quantidade = (float) $linha['quantidade'];
        $toma->indicacoes = $linha['indicacoes'];
        return $toma;
    }

    private function executar(string $sql, array $valores): PDOStatement
    {
        try {
            $comando = ConexaoBD::get()->prepare($sql);
            $comando->execute($valores);
            return $comando;
        } catch (PDOException $e) {
            throw new DataAccessException('Erro ao aceder às tomas.', $e->errorInfo[1] ?? 0, $e);
        }
    }
}
