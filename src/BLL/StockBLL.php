<?php

declare(strict_types=1);

namespace App\BLL;

use App\DAL\Interfaces\IStockDAL;
use App\DAL\StockDAL;
use App\Exception\AcessoRecusadoException;
use App\Exception\DataAccessException;
use App\Exception\ValidacaoException;
use App\Model\DespesaMensal;
use App\Model\Stock;
use App\Model\TomaSemStock;

final class StockBLL
{
    private const MAXIMO_MOVIMENTOS = 10;
    private const MESES_DA_DESPESA = 12;
    private const MYSQL_VALOR_REPETIDO = 1062;

    private IStockDAL $dal;
    private int $idLar;
    private int $idUtilizador;

    public function __construct(?array $utilizador, ?IStockDAL $dal = null)
    {
        if ($utilizador === null || $utilizador['perfil'] !== 'TECNICO') {
            throw new AcessoRecusadoException('Não tem permissão para gerir stocks.');
        }

        $this->idLar = (int) $utilizador['id_lar'];
        $this->idUtilizador = (int) $utilizador['id_utilizador'];
        $this->dal = $dal ?? new StockDAL();
    }

    public function listarUtentes(): array
    {
        return $this->dal->listarUtentes($this->idLar);
    }

    public function listarPorUtente(int $idUtente): array
    {
        $this->exigirUtenteDoLar($idUtente);
        return $this->dal->listarPorUtente($idUtente);
    }

    public function listarMovimentos(int $idUtente): array
    {
        $this->exigirUtenteDoLar($idUtente);
        return $this->dal->listarMovimentos($idUtente, self::MAXIMO_MOVIMENTOS);
    }

    public function listarMedicamentos(int $idUtente): array
    {
        $this->exigirUtenteDoLar($idUtente);
        return $this->dal->listarMedicamentos($idUtente);
    }

    public function listarStockDoLar(string $texto): array
    {
        return $this->dal->listarStockDoLar($this->idLar, $texto);
    }

    public function listarPorMedicamento(int $idMedicamento): array
    {
        return $this->dal->listarPorMedicamento($this->idLar, $idMedicamento);
    }

    public function listarAEncomendar(): array
    {
        return $this->dal->listarAEncomendar($this->idLar);
    }

    public function mudarEncomenda(int $idStock, bool $encomendado): void
    {
        foreach ($this->listarAEncomendar() as $stock) {
            if ($stock->idStock === $idStock) {
                $this->dal->mudarEncomenda($idStock, $encomendado);
                return;
            }
        }
        throw new ValidacaoException('Este medicamento já não está na lista a encomendar.');
    }

    public function medicamentoFoiGasto(string $estado, ?string $motivo): bool
    {
        return $estado === 'ADMINISTRADA' || $motivo === 'VOMITOU' || $motivo === 'DOSE_PERDIDA';
    }

    public function temStock(int $idUtente, int $idMedicamento, float $quantidade): bool
    {
        $this->exigirUtenteDoLar($idUtente);
        return $this->dal->obterQuantidade($idUtente, $idMedicamento) >= $quantidade;
    }

    public function descontar(int $idUtente, int $idMedicamento, float $quantidade, int $idToma): void
    {
        $this->exigirUtenteDoLar($idUtente);
        if ($quantidade <= 0) {
            throw new ValidacaoException('A quantidade da toma tem de ser maior do que 0.');
        }
        if (!$this->dal->descontar($idUtente, $idMedicamento, $quantidade, $idToma, $this->idUtilizador)) {
            throw new ValidacaoException('O utente não tem stock suficiente deste medicamento.');
        }
    }

    public function obterTomaSemStock(array $pedido): TomaSemStock
    {
        $idToma = (int) ($pedido['toma'] ?? 0);
        if ($idToma !== 0) {
            $toma = $this->dal->obterToma($idToma, $this->idLar);
        } else {
            $prevista = $this->lerDataHora($pedido['prevista'] ?? '');
            $toma = $this->dal->obterTomaPendente((int) ($pedido['terapeutica'] ?? 0), $prevista, $this->idLar);
        }

        if ($toma === null) {
            throw new ValidacaoException('Toma não encontrada ou já registada.');
        }
        if ($toma->validada) {
            throw new ValidacaoException('Esta toma já foi validada.');
        }
        if (!$this->medicamentoFoiGasto($toma->estado, $toma->motivo)) {
            throw new ValidacaoException('Nesta toma o medicamento não foi gasto, por isso não desconta stock.');
        }
        if ($this->temStock($toma->idUtente, $toma->idMedicamento, $toma->quantidade)) {
            throw new ValidacaoException($toma->nomeUtente . ' tem stock suficiente. Não é preciso usar o de outro utente.');
        }
        return $toma;
    }

    public function listarQuemPodeCeder(TomaSemStock $toma): array
    {
        $stocks = [];
        foreach ($this->listarPorMedicamento($toma->idMedicamento) as $stock) {
            if ($stock->idUtente !== $toma->idUtente && $stock->quantidade >= $toma->quantidade) {
                $stocks[] = $stock;
            }
        }
        return $stocks;
    }

    public function usarStock(TomaSemStock $toma, int $idStock): void
    {
        $escolhido = null;
        foreach ($this->listarQuemPodeCeder($toma) as $stock) {
            if ($stock->idStock === $idStock) {
                $escolhido = $stock;
            }
        }
        if ($escolhido === null) {
            throw new ValidacaoException('O stock escolhido já não chega. Escolha outro utente.');
        }

        try {
            $gravado = $this->dal->usarStock($toma, $escolhido->idUtente, $this->idUtilizador);
        } catch (DataAccessException $e) {
            if ($e->getCode() === self::MYSQL_VALOR_REPETIDO) {
                throw new ValidacaoException('Esta toma já foi registada por outro técnico.');
            }
            throw $e;
        }
        if (!$gravado) {
            throw new ValidacaoException('O stock ou a toma mudaram entretanto. Nada foi gravado, escolha outra vez.');
        }
    }

    public function listarMeses(): array
    {
        $meses = [];
        for ($i = 0; $i < self::MESES_DA_DESPESA; $i++) {
            $meses[] = date('Y-m', strtotime(date('Y-m-01') . ' -' . $i . ' months'));
        }
        return $meses;
    }

    public function calcularDespesa(int $idUtente, string $mes): DespesaMensal
    {
        $this->exigirUtenteDoLar($idUtente);
        if (!in_array($mes, $this->listarMeses(), true)) {
            throw new ValidacaoException('Escolha um dos meses da lista.');
        }
        return $this->dal->calcularDespesa($idUtente, $mes);
    }

    public function registarEntrada(int $idUtente, array $dados): void
    {
        $medicamentos = $this->listarMedicamentos($idUtente);
        $idMedicamento = (int) ($dados['medicamento'] ?? 0);
        if (!isset($medicamentos[$idMedicamento])) {
            throw new ValidacaoException('Escolha o medicamento.');
        }

        $quantidade = $this->lerNumero($dados['quantidade'] ?? '', 2);
        if ($quantidade === null || $quantidade <= 0) {
            throw new ValidacaoException('A quantidade tem de ser um número maior do que 0, até 2 casas decimais.');
        }

        $preco = $this->lerNumero($dados['preco'] ?? '', 4);
        if ($preco === null) {
            throw new ValidacaoException('O preço tem de ser um número que não seja negativo, até 4 casas decimais.');
        }

        $this->dal->registarEntrada($idUtente, $idMedicamento, $quantidade, $preco, $this->idUtilizador);
    }

    public function acertar(int $idUtente, array $dados): void
    {
        $stock = $this->procurarStock($idUtente, (int) ($dados['stock'] ?? 0));

        $contada = $this->lerNumero($dados['contada'] ?? '', 2);
        if ($contada === null) {
            throw new ValidacaoException('A quantidade contada tem de ser um número que não seja negativo, até 2 casas decimais.');
        }
        if ($contada === $stock->quantidade) {
            throw new ValidacaoException('A quantidade contada é igual à do stock. Não há nada a acertar.');
        }

        $motivo = trim($dados['motivo'] ?? '');
        if ($motivo === '' || mb_strlen($motivo) > 200) {
            throw new ValidacaoException('Indique o motivo do acerto, até 200 caracteres.');
        }

        $this->dal->acertar($stock->idStock, $contada, $motivo, $this->idUtilizador);
    }

    public function definirMinimo(int $idUtente, array $dados): void
    {
        $stock = $this->procurarStock($idUtente, (int) ($dados['stock'] ?? 0));

        $minimo = $this->lerNumero($dados['minimo'] ?? '', 2);
        if ($minimo === null) {
            throw new ValidacaoException('O mínimo tem de ser um número que não seja negativo, até 2 casas decimais.');
        }

        $this->dal->definirMinimo($stock->idStock, $minimo);
    }

    private function procurarStock(int $idUtente, int $idStock): Stock
    {
        foreach ($this->listarPorUtente($idUtente) as $stock) {
            if ($stock->idStock === $idStock) {
                return $stock;
            }
        }
        throw new ValidacaoException('Escolha o medicamento.');
    }

    private function lerDataHora(mixed $texto): string
    {
        $momento = is_string($texto) ? strtotime($texto) : false;
        if ($momento === false || date('Y-m-d H:i:s', $momento) !== $texto) {
            throw new ValidacaoException('Toma não encontrada.');
        }
        if (date('Y-m-d', $momento) > date('Y-m-d')) {
            throw new ValidacaoException('Esta toma ainda não é para hoje.');
        }
        return $texto;
    }

    private function lerNumero(string $texto, int $casasDecimais): ?float
    {
        $texto = str_replace(',', '.', trim($texto));
        if (!preg_match('/^[0-9]{1,5}(\.[0-9]{1,' . $casasDecimais . '})?$/', $texto)) {
            return null;
        }
        return (float) $texto;
    }

    private function exigirUtenteDoLar(int $idUtente): void
    {
        $utentes = $this->listarUtentes();
        if (!isset($utentes[$idUtente])) {
            throw new ValidacaoException('Utente não encontrado.');
        }
    }
}
