<?php

declare(strict_types=1);

namespace App\DAL;

use App\DAL\Interfaces\IStockDAL;
use App\Exception\DataAccessException;
use App\Model\DespesaMensal;
use App\Model\MovimentoStock;
use App\Model\Stock;
use App\Model\StockLar;
use App\Model\TomaSemStock;
use PDOException;
use PDOStatement;

final class StockDAL implements IStockDAL
{
    private const NOME_COM_MARCA = "CONCAT(medicamento.nome, ' (', medicamento.marca, ')')";

    public function listarPorUtente(int $idUtente): array
    {
        $comando = $this->executar(
            'SELECT stock.*, ' . self::NOME_COM_MARCA . ' AS nome_medicamento, medicamento.dose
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
            'SELECT movimento_stock.*, ' . self::NOME_COM_MARCA . ' AS nome_medicamento, medicamento.dose,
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
            'SELECT id_medicamento, ' . self::NOME_COM_MARCA . ' AS nome, dose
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
            $this->executar(
                "INSERT INTO movimento_stock (id_stock, id_utilizador, tipo, quantidade, preco_unitario, motivo)
                 SELECT id_stock, ?, 'ACERTO', ? - quantidade, preco_unitario, ?
                   FROM stock
                  WHERE id_stock = ?",
                [$idUtilizador, $quantidadeContada, $motivo, $idStock]
            );
            $this->executar(
                'UPDATE stock
                    SET quantidade = ?,
                        data_encomenda = CASE WHEN ? > quantidade_minima THEN NULL ELSE data_encomenda END
                  WHERE id_stock = ?',
                [$quantidadeContada, $quantidadeContada, $idStock]
            );
            $pdo->commit();
        } catch (DataAccessException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public function definirMinimo(int $idStock, float $minimo): void
    {
        $this->executar(
            'UPDATE stock
                SET quantidade_minima = ?,
                    data_encomenda = CASE WHEN quantidade > ? THEN NULL ELSE data_encomenda END
              WHERE id_stock = ?',
            [$minimo, $minimo, $idStock]
        );
    }

    public function listarStockDoLar(int $idLar, string $texto): array
    {
        $procurar = '%' . addcslashes($texto, '%_\\') . '%';
        $comando = $this->executar(
            'SELECT medicamento.id_medicamento, ' . self::NOME_COM_MARCA . ' AS nome_medicamento, medicamento.dose,
                    SUM(stock.quantidade) AS quantidade_total,
                    COUNT(*) AS total_utentes,
                    COUNT(CASE WHEN stock.quantidade <= stock.quantidade_minima
                                AND stock.data_encomenda IS NULL THEN 1 END) AS total_a_encomendar
               FROM stock
               JOIN utente ON utente.id_utente = stock.id_utente
               JOIN medicamento ON medicamento.id_medicamento = stock.id_medicamento
              WHERE utente.id_lar = ? AND utente.ativo = TRUE
                AND (medicamento.nome LIKE ? OR medicamento.principio_ativo LIKE ?)
              GROUP BY medicamento.id_medicamento
              ORDER BY medicamento.nome, medicamento.dose',
            [$idLar, $procurar, $procurar]
        );

        $totais = [];
        foreach ($comando->fetchAll() as $linha) {
            $total = new StockLar();
            $total->idMedicamento = $linha['id_medicamento'];
            $total->nomeMedicamento = $linha['nome_medicamento'];
            $total->dose = $linha['dose'];
            $total->quantidadeTotal = (float) $linha['quantidade_total'];
            $total->totalUtentes = $linha['total_utentes'];
            $total->totalAEncomendar = $linha['total_a_encomendar'];
            $totais[] = $total;
        }
        return $totais;
    }

    public function listarPorMedicamento(int $idLar, int $idMedicamento): array
    {
        $comando = $this->executar(
            'SELECT stock.*, ' . self::NOME_COM_MARCA . ' AS nome_medicamento, medicamento.dose,
                    utente.nome AS nome_utente
               FROM stock
               JOIN utente ON utente.id_utente = stock.id_utente
               JOIN medicamento ON medicamento.id_medicamento = stock.id_medicamento
              WHERE utente.id_lar = ? AND utente.ativo = TRUE AND stock.id_medicamento = ?
              ORDER BY stock.quantidade DESC, utente.nome',
            [$idLar, $idMedicamento]
        );

        $stocks = [];
        foreach ($comando->fetchAll() as $linha) {
            $stocks[] = $this->criarStock($linha);
        }
        return $stocks;
    }

    public function listarAEncomendar(int $idLar): array
    {
        $comando = $this->executar(
            "SELECT stock.*, " . self::NOME_COM_MARCA . " AS nome_medicamento, medicamento.dose,
                    utente.nome AS nome_utente,
                    EXISTS (SELECT 1 FROM terapeutica
                             WHERE terapeutica.id_utente = stock.id_utente
                               AND terapeutica.id_medicamento = stock.id_medicamento
                               AND terapeutica.tipo = 'SOS' AND terapeutica.estado = 'ATIVA') AS sos
               FROM stock
               JOIN utente ON utente.id_utente = stock.id_utente
               JOIN medicamento ON medicamento.id_medicamento = stock.id_medicamento
              WHERE utente.id_lar = ? AND utente.ativo = TRUE
                AND stock.quantidade <= stock.quantidade_minima
              ORDER BY stock.data_encomenda IS NOT NULL, medicamento.nome, medicamento.dose, utente.nome",
            [$idLar]
        );

        $stocks = [];
        foreach ($comando->fetchAll() as $linha) {
            $stocks[] = $this->criarStock($linha);
        }
        return $stocks;
    }

    public function mudarEncomenda(int $idStock, bool $encomendado): void
    {
        $data = $encomendado ? date('Y-m-d H:i:s') : null;
        $this->executar('UPDATE stock SET data_encomenda = ? WHERE id_stock = ?', [$data, $idStock]);
    }

    public function obterQuantidade(int $idUtente, int $idMedicamento): float
    {
        $comando = $this->executar(
            'SELECT quantidade FROM stock WHERE id_utente = ? AND id_medicamento = ?',
            [$idUtente, $idMedicamento]
        );
        return (float) $comando->fetchColumn();
    }

    public function descontar(int $idUtente, int $idMedicamento, float $quantidade, int $idToma, int $idUtilizador): bool
    {
        if (!ConexaoBD::get()->inTransaction()) {
            throw new DataAccessException('O stock só pode ser descontado dentro da transação que valida a toma.');
        }

        $comando = $this->executar(
            'UPDATE stock
                SET quantidade = quantidade - ?
              WHERE id_utente = ? AND id_medicamento = ? AND quantidade >= ?',
            [$quantidade, $idUtente, $idMedicamento, $quantidade]
        );
        if ($comando->rowCount() === 0) {
            return false;
        }

        $this->executar(
            "INSERT INTO movimento_stock (id_stock, id_toma, id_utilizador, tipo, quantidade, preco_unitario)
             SELECT id_stock, ?, ?, 'SAIDA', ?, preco_unitario
               FROM stock
              WHERE id_utente = ? AND id_medicamento = ?",
            [$idToma, $idUtilizador, $quantidade, $idUtente, $idMedicamento]
        );
        return true;
    }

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

    public function calcularDespesa(int $idUtente, string $mes): DespesaMensal
    {
        $inicio = $mes . '-01';
        $linha = $this->executar(
            "SELECT SUM(CASE WHEN movimento_stock.tipo = 'ENTRADA'
                             THEN movimento_stock.quantidade * movimento_stock.preco_unitario ELSE 0 END) AS entradas,
                    SUM(CASE WHEN movimento_stock.tipo = 'SAIDA' AND stock.id_utente <> ?
                             THEN movimento_stock.quantidade * movimento_stock.preco_unitario ELSE 0 END) AS usado,
                    SUM(CASE WHEN movimento_stock.tipo = 'SAIDA' AND terapeutica.id_utente <> ?
                             THEN movimento_stock.quantidade * movimento_stock.preco_unitario ELSE 0 END) AS cedido
               FROM movimento_stock
               JOIN stock ON stock.id_stock = movimento_stock.id_stock
               LEFT JOIN toma ON toma.id_toma = movimento_stock.id_toma
               LEFT JOIN terapeutica ON terapeutica.id_terapeutica = toma.id_terapeutica
              WHERE (stock.id_utente = ? OR terapeutica.id_utente = ?)
                AND movimento_stock.data_hora >= ?
                AND movimento_stock.data_hora < DATE_ADD(?, INTERVAL 1 MONTH)",
            [$idUtente, $idUtente, $idUtente, $idUtente, $inicio, $inicio]
        )->fetch();

        $despesa = new DespesaMensal();
        $despesa->entradas = (float) $linha['entradas'];
        $despesa->usado = (float) $linha['usado'];
        $despesa->cedido = (float) $linha['cedido'];
        return $despesa;
    }

    public function obterToma(int $idToma, int $idLar): ?TomaSemStock
    {
        $linha = $this->executar(
            'SELECT toma.*, terapeutica.id_utente, terapeutica.id_medicamento, utente.nome AS nome_utente,
                    ' . self::NOME_COM_MARCA . ' AS nome_medicamento, medicamento.dose
               FROM toma
               JOIN terapeutica ON terapeutica.id_terapeutica = toma.id_terapeutica
               JOIN utente ON utente.id_utente = terapeutica.id_utente
               JOIN medicamento ON medicamento.id_medicamento = terapeutica.id_medicamento
              WHERE toma.id_toma = ? AND utente.id_lar = ? AND utente.ativo = TRUE',
            [$idToma, $idLar]
        )->fetch();
        if ($linha === false) {
            return null;
        }

        $toma = $this->criarToma($linha);
        $toma->idToma = $linha['id_toma'];
        $toma->dataHoraPrevista = $linha['data_hora_prevista'];
        $toma->sos = (bool) $linha['sos'];
        $toma->estado = $linha['estado'];
        $toma->motivo = $linha['motivo'];
        $toma->validada = (bool) $linha['validada'];
        return $toma;
    }

    public function obterTomaPendente(int $idTerapeutica, string $prevista, int $idLar): ?TomaSemStock
    {
        $linha = $this->executar(
            "SELECT terapeutica.*, utente.nome AS nome_utente,
                    " . self::NOME_COM_MARCA . " AS nome_medicamento, medicamento.dose
               FROM terapeutica
               JOIN utente ON utente.id_utente = terapeutica.id_utente
               JOIN medicamento ON medicamento.id_medicamento = terapeutica.id_medicamento
               JOIN horario_toma ON horario_toma.id_terapeutica = terapeutica.id_terapeutica
              WHERE terapeutica.id_terapeutica = ? AND utente.id_lar = ? AND utente.ativo = TRUE
                AND terapeutica.tipo = 'FIXA' AND terapeutica.estado = 'ATIVA'
                AND terapeutica.data_inicio <= DATE(?)
                AND (terapeutica.data_fim IS NULL OR terapeutica.data_fim >= DATE(?))
                AND horario_toma.dia_semana = WEEKDAY(?) + 1 AND horario_toma.hora = TIME(?)
                AND NOT EXISTS (SELECT 1 FROM toma
                                 WHERE toma.id_terapeutica = terapeutica.id_terapeutica
                                   AND toma.data_hora_prevista = ?)",
            [$idTerapeutica, $idLar, $prevista, $prevista, $prevista, $prevista, $prevista]
        )->fetch();
        if ($linha === false) {
            return null;
        }

        $toma = $this->criarToma($linha);
        $toma->dataHoraPrevista = $prevista;
        return $toma;
    }

    public function usarStock(TomaSemStock $toma, int $idUtenteQueCede, int $idUtilizador): bool
    {
        $pdo = ConexaoBD::get();
        $pdo->beginTransaction();
        try {
            $idToma = $toma->idToma;
            $gravada = true;
            if ($idToma === null) {
                $this->executar(
                    "INSERT INTO toma (id_terapeutica, id_utilizador_registo, id_utilizador_validacao, data_hora_prevista,
                                       data_hora_real, quantidade, estado, validada, data_hora_validacao)
                     VALUES (?, ?, ?, ?, NOW(), ?, 'ADMINISTRADA', TRUE, NOW())",
                    [$toma->idTerapeutica, $idUtilizador, $idUtilizador, $toma->dataHoraPrevista, $toma->quantidade]
                );
                $idToma = (int) $pdo->lastInsertId();
            } else {
                $comando = $this->executar(
                    'UPDATE toma
                        SET validada = TRUE, id_utilizador_validacao = ?, data_hora_validacao = NOW()
                      WHERE id_toma = ? AND validada = FALSE AND estado = ? AND quantidade = ?',
                    [$idUtilizador, $idToma, $toma->estado, $toma->quantidade]
                );
                $gravada = $comando->rowCount() === 1;
            }

            if (!$gravada || !$this->descontar($idUtenteQueCede, $toma->idMedicamento, $toma->quantidade, $idToma, $idUtilizador)) {
                $pdo->rollBack();
                return false;
            }
            $pdo->commit();
            return true;
        } catch (DataAccessException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    private function criarToma(array $linha): TomaSemStock
    {
        $toma = new TomaSemStock();
        $toma->idTerapeutica = $linha['id_terapeutica'];
        $toma->idUtente = $linha['id_utente'];
        $toma->nomeUtente = $linha['nome_utente'];
        $toma->idMedicamento = $linha['id_medicamento'];
        $toma->nomeMedicamento = $linha['nome_medicamento'];
        $toma->dose = $linha['dose'];
        $toma->quantidade = (float) $linha['quantidade'];
        return $toma;
    }

    private function criarStock(array $linha): Stock
    {
        $stock = new Stock();
        $stock->idStock = $linha['id_stock'];
        $stock->idUtente = $linha['id_utente'];
        $stock->nomeUtente = $linha['nome_utente'] ?? '';
        $stock->idMedicamento = $linha['id_medicamento'];
        $stock->nomeMedicamento = $linha['nome_medicamento'];
        $stock->dose = $linha['dose'];
        $stock->quantidade = (float) $linha['quantidade'];
        $stock->quantidadeMinima = (float) $linha['quantidade_minima'];
        $stock->dataEncomenda = $linha['data_encomenda'];
        $stock->sos = (bool) ($linha['sos'] ?? false);
        if ($linha['preco_unitario'] !== null) {
            $stock->precoUnitario = (float) $linha['preco_unitario'];
        }

        return $stock;
    }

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
