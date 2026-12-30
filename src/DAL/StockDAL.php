<?php

declare(strict_types=1);

namespace App\DAL;

use App\DAL\Interfaces\IStockDAL;
use App\Exception\DataAccessException;
use App\Model\MovimentoStock;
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

    public function listarUtentes(int $idLar): array
    {
        $comando = $this->executar(
            'SELECT id_utente, nome FROM utente WHERE id_lar = ? AND ativo = TRUE ORDER BY nome',
            [$idLar]
        );

        $utentes = [];
        foreach ($comando->fetchAll() as $linha) {
            $utentes[$linha['id_utente']] = $linha['nome'];
        }
        return $utentes;
    }

    public function listarMovimentos(int $idUtente, int $maximo): array
    {
        $comando = $this->executar(
            'SELECT movimento_stock.*, medicamento.nome AS nome_medicamento, medicamento.dose,
                    utilizador.nome AS nome_tecnico
               FROM movimento_stock
               JOIN stock ON stock.id_stock = movimento_stock.id_stock
               JOIN medicamento ON medicamento.id_medicamento = stock.id_medicamento
               JOIN utilizador ON utilizador.id_utilizador = movimento_stock.id_utilizador
              WHERE stock.id_utente = ?
              ORDER BY movimento_stock.data_hora DESC, movimento_stock.id_movimento DESC
              LIMIT ?',
            [$idUtente, $maximo]
        );

        $movimentos = [];
        foreach ($comando->fetchAll() as $linha) {
            $movimentos[] = $this->criarMovimento($linha);
        }
        return $movimentos;
    }

    public function listarMedicamentos(int $idUtente): array
    {
        $comando = $this->executar(
            'SELECT id_medicamento, nome, dose
               FROM medicamento
              WHERE ativo = TRUE
                 OR id_medicamento IN (SELECT id_medicamento FROM stock WHERE id_utente = ?)
              ORDER BY nome, dose',
            [$idUtente]
        );

        $medicamentos = [];
        foreach ($comando->fetchAll() as $linha) {
            $medicamentos[$linha['id_medicamento']] = $linha['nome'] . ' ' . $linha['dose'];
        }
        return $medicamentos;
    }

    public function registarEntrada(int $idUtente, int $idMedicamento, float $quantidade, float $preco, int $idUtilizador): void
    {
        $pdo = ConexaoBD::get();
        $pdo->beginTransaction();
        try {
            $this->executar(
                'INSERT INTO stock (id_utente, id_medicamento, quantidade, preco_unitario)
                 VALUES (?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE quantidade = quantidade + ?, preco_unitario = ?, data_encomenda = NULL',
                [$idUtente, $idMedicamento, $quantidade, $preco, $quantidade, $preco]
            );
            $this->executar(
                "INSERT INTO movimento_stock (id_stock, id_utilizador, tipo, quantidade, preco_unitario)
                 SELECT id_stock, ?, 'ENTRADA', ?, ?
                   FROM stock
                  WHERE id_utente = ? AND id_medicamento = ?",
                [$idUtilizador, $quantidade, $preco, $idUtente, $idMedicamento]
            );
            $pdo->commit();
        } catch (DataAccessException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public function acertar(int $idStock, float $quantidadeContada, string $motivo, int $idUtilizador): void
    {
        $pdo = ConexaoBD::get();
        $pdo->beginTransaction();
        try {
            // O movimento vai primeiro, porque a diferença precisa da quantidade antiga.
            $this->executar(
                "INSERT INTO movimento_stock (id_stock, id_utilizador, tipo, quantidade, preco_unitario, motivo)
                 SELECT id_stock, ?, 'ACERTO', ? - quantidade, preco_unitario, ?
                   FROM stock
                  WHERE id_stock = ?",
                [$idUtilizador, $quantidadeContada, $motivo, $idStock]
            );
            $this->executar('UPDATE stock SET quantidade = ? WHERE id_stock = ?', [$quantidadeContada, $idStock]);
            $pdo->commit();
        } catch (DataAccessException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public function definirMinimo(int $idStock, float $minimo): void
    {
        $this->executar('UPDATE stock SET quantidade_minima = ? WHERE id_stock = ?', [$minimo, $idStock]);
    }

    /** Passa uma linha da tabela para um objeto MovimentoStock. */
    private function criarMovimento(array $linha): MovimentoStock
    {
        $movimento = new MovimentoStock();
        $movimento->idMovimento = $linha['id_movimento'];
        $movimento->idStock = $linha['id_stock'];
        $movimento->idToma = $linha['id_toma'];
        $movimento->idUtilizador = $linha['id_utilizador'];
        $movimento->tipo = $linha['tipo'];
        $movimento->quantidade = (float) $linha['quantidade'];
        $movimento->dataHora = $linha['data_hora'];
        $movimento->motivo = $linha['motivo'];
        $movimento->nomeMedicamento = $linha['nome_medicamento'];
        $movimento->dose = $linha['dose'];
        $movimento->nomeTecnico = $linha['nome_tecnico'];
        if ($linha['preco_unitario'] !== null) {
            $movimento->precoUnitario = (float) $linha['preco_unitario'];
        }

        return $movimento;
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
