<?php

declare(strict_types=1);

namespace App\DAL;

use App\DAL\Interfaces\IStockDAL;
use App\Exception\DataAccessException;
use App\Model\Stock;
use PDOException;
use PDOStatement;

/**
 * Lê e grava os stocks na base de dados.
 */
final class StockDAL implements IStockDAL
{
    public function listarPorUtente(int $idUtente): array
    {
        $comando = $this->executar(
            'SELECT stock.*, medicamento.nome AS nome_medicamento, medicamento.dose
               FROM stock
               JOIN medicamento ON medicamento.id_medicamento = stock.id_medicamento
              WHERE stock.id_utente = ?
              ORDER BY medicamento.nome, medicamento.dose',
            [$idUtente]
        );

        $stocks = [];
        foreach ($comando->fetchAll() as $linha) {
            $stocks[] = $this->criarStock($linha);
        }
        return $stocks;
    }

    /** Passa uma linha da tabela para um objeto Stock. */
    private function criarStock(array $linha): Stock
    {
        $stock = new Stock();
        $stock->idStock = $linha['id_stock'];
        $stock->idUtente = $linha['id_utente'];
        $stock->idMedicamento = $linha['id_medicamento'];
        $stock->nomeMedicamento = $linha['nome_medicamento'];
        $stock->dose = $linha['dose'];
        $stock->quantidade = (float) $linha['quantidade'];
        $stock->quantidadeMinima = (float) $linha['quantidade_minima'];
        $stock->dataEncomenda = $linha['data_encomenda'];
        if ($linha['preco_unitario'] !== null) {
            $stock->precoUnitario = (float) $linha['preco_unitario'];
        }

        return $stock;
    }

    /** Corre o SQL com prepared statements. */
    private function executar(string $sql, array $valores): PDOStatement
    {
        try {
            $comando = ConexaoBD::get()->prepare($sql);
            $comando->execute($valores);
            return $comando;
        } catch (PDOException $e) {
            throw new DataAccessException('Erro ao aceder aos stocks.', $e->errorInfo[1] ?? 0, $e);
        }
    }
}
