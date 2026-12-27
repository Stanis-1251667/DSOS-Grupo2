<?php

declare(strict_types=1);

namespace App\DAL;

use App\DAL\Interfaces\IMedicamentoDAL;
use App\Exception\DataAccessException;
use App\Model\Enums\Forma;
use App\Model\Enums\ViaToma;
use App\Model\Medicamento;
use PDOException;
use PDOStatement;

/**
 * Lê e grava os medicamentos na base de dados.
 */
final class MedicamentoDAL implements IMedicamentoDAL
{
    public function pesquisar(string $texto, ?ViaToma $via, ?Forma $forma, ?bool $ativo): array
    {
        // No LIKE, % e _ têm um significado especial; com \ antes contam como texto normal.
        $procurado = '%' . addcslashes($texto, '%_\\') . '%';
        $sql = 'SELECT * FROM medicamento WHERE (nome LIKE ? OR principio_ativo LIKE ?)';
        $valores = [$procurado, $procurado];

        if ($via !== null) {
            $sql .= ' AND via_toma = ?';
            $valores[] = $via->value;
        }
        if ($forma !== null) {
            $sql .= ' AND forma = ?';
            $valores[] = $forma->value;
        }
        if ($ativo !== null) {
            $sql .= ' AND ativo = ?';
            $valores[] = (int) $ativo;
        }

        $medicamentos = [];
        foreach ($this->executar($sql . ' ORDER BY nome, dose', $valores)->fetchAll() as $linha) {
            $medicamentos[] = $this->criarMedicamento($linha);
        }
        return $medicamentos;
    }

    public function procurarPorId(int $idMedicamento): ?Medicamento
    {
        $linha = $this->executar('SELECT * FROM medicamento WHERE id_medicamento = ?', [$idMedicamento])->fetch();

        return $linha ? $this->criarMedicamento($linha) : null;
    }

    public function procurarIgual(Medicamento $medicamento): ?Medicamento
    {
        $linha = $this->executar(
            'SELECT * FROM medicamento
              WHERE nome = ? AND marca = ? AND dose = ? AND via_toma = ? AND forma = ? AND id_medicamento <> ?',
            [
                $medicamento->nome,
                $medicamento->marca,
                $medicamento->dose,
                $medicamento->viaToma->value,
                $medicamento->forma->value,
                $medicamento->idMedicamento ?? 0,
            ]
        )->fetch();

        return $linha ? $this->criarMedicamento($linha) : null;
    }

    public function contarTerapeuticas(int $idMedicamento): int
    {
        return (int) $this->executar(
            'SELECT COUNT(*) FROM terapeutica WHERE id_medicamento = ?',
            [$idMedicamento]
        )->fetchColumn();
    }

    public function contarTerapeuticasAtivas(int $idMedicamento): int
    {
        return (int) $this->executar(
            "SELECT COUNT(*) FROM terapeutica WHERE id_medicamento = ? AND estado = 'ATIVA'",
            [$idMedicamento]
        )->fetchColumn();
    }

    public function inserir(Medicamento $medicamento): int
    {
        $this->executar(
            'INSERT INTO medicamento (id_importacao, nome, principio_ativo, marca, dose, via_toma, forma)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            [
                $medicamento->idImportacao,
                $medicamento->nome,
                $medicamento->principioAtivo,
                $medicamento->marca,
                $medicamento->dose,
                $medicamento->viaToma->value,
                $medicamento->forma->value,
            ]
        );

        return (int) ConexaoBD::get()->lastInsertId();
    }

    public function atualizar(Medicamento $medicamento): void
    {
        $this->executar(
            'UPDATE medicamento
                SET nome = ?, principio_ativo = ?, marca = ?, dose = ?, via_toma = ?, forma = ?
              WHERE id_medicamento = ?',
            [
                $medicamento->nome,
                $medicamento->principioAtivo,
                $medicamento->marca,
                $medicamento->dose,
                $medicamento->viaToma->value,
                $medicamento->forma->value,
                $medicamento->idMedicamento,
            ]
        );
    }

    public function mudarEstado(int $idMedicamento, bool $ativo): void
    {
        $this->executar('UPDATE medicamento SET ativo = ? WHERE id_medicamento = ?', [(int) $ativo, $idMedicamento]);
    }

    /** Passa uma linha da tabela para um objeto Medicamento. */
    private function criarMedicamento(array $linha): Medicamento
    {
        $medicamento = new Medicamento();
        $medicamento->idMedicamento = $linha['id_medicamento'];
        $medicamento->nome = $linha['nome'];
        $medicamento->principioAtivo = $linha['principio_ativo'];
        $medicamento->marca = $linha['marca'];
        $medicamento->dose = $linha['dose'];
        $medicamento->viaToma = ViaToma::from($linha['via_toma']);
        $medicamento->forma = Forma::from($linha['forma']);
        $medicamento->ativo = (bool) $linha['ativo'];
        $medicamento->idImportacao = $linha['id_importacao'];

        return $medicamento;
    }

    /** Corre o SQL com prepared statements. O código da exceção é o do MySQL (1062 = valor repetido). */
    private function executar(string $sql, array $valores): PDOStatement
    {
        try {
            $comando = ConexaoBD::get()->prepare($sql);
            $comando->execute($valores);
            return $comando;
        } catch (PDOException $e) {
            throw new DataAccessException('Erro ao aceder aos medicamentos.', $e->errorInfo[1] ?? 0, $e);
        }
    }
}
