<?php

declare(strict_types=1);

namespace App\DAL;

use App\DAL\Interfaces\ITerapeuticaDAL;
use App\Exception\DataAccessException;
use App\Model\Enums\Forma;
use App\Model\Enums\ViaToma;
use App\Model\OpcaoMedicamento;
use App\Model\Terapeutica;
use PDOException;
use PDOStatement;

/**
 * Lê e grava as terapêuticas na base de dados.
 */
final class TerapeuticaDAL implements ITerapeuticaDAL
{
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
            $medicamento = new OpcaoMedicamento();
            $medicamento->idMedicamento = $linha['id_medicamento'];
            $medicamento->nome = $linha['nome'];
            $medicamento->principioAtivo = $linha['principio_ativo'];
            $medicamento->marca = $linha['marca'];
            $medicamento->dose = $linha['dose'];
            $medicamento->viaToma = ViaToma::from($linha['via_toma']);
            $medicamento->forma = Forma::from($linha['forma']);
            $medicamentos[$medicamento->idMedicamento] = $medicamento;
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

            foreach ($terapeutica->horarios as $horario) {
                $this->executar(
                    'INSERT INTO horario_toma (id_terapeutica, dia_semana, hora) VALUES (?, ?, ?)',
                    [$idTerapeutica, $horario->diaSemana, $horario->hora]
                );
            }
            $pdo->commit();
            return $idTerapeutica;
        } catch (DataAccessException $e) {
            $pdo->rollBack();
            throw $e;
        }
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
