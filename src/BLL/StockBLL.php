<?php

declare(strict_types=1);

namespace App\BLL;

use App\DAL\Interfaces\IStockDAL;
use App\DAL\StockDAL;
use App\Exception\AcessoRecusadoException;
use App\Exception\ValidacaoException;
use App\Model\Stock;

/**
 * Regras dos stocks. Só os técnicos os gerem, e apenas os dos utentes do seu lar.
 */
final class StockBLL
{
    private const MAXIMO_MOVIMENTOS = 10;

    private IStockDAL $dal;
    private int $idLar;
    private int $idUtilizador;

    /** @param array|null $utilizador o utilizador da sessão */
    public function __construct(?array $utilizador, ?IStockDAL $dal = null)
    {
        if ($utilizador === null || $utilizador['perfil'] !== 'TECNICO') {
            throw new AcessoRecusadoException('Não tem permissão para gerir stocks.');
        }

        $this->idLar = (int) $utilizador['id_lar'];
        $this->idUtilizador = (int) $utilizador['id_utilizador'];
        $this->dal = $dal ?? new StockDAL();
    }

    /** Utentes ativos do lar do técnico, no formato id => nome. */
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

    /** Regista os medicamentos que chegaram para um utente, com os dados do formulário. */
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

    /** Corrige a quantidade de um stock para a que o técnico contou no armário. */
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

    /** Quando a quantidade chega ao mínimo, o medicamento aparece na lista a encomendar. */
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

    /** Passa o texto do formulário para número. Devolve null se não for válido ou for negativo. */
    private function lerNumero(string $texto, int $casasDecimais): ?float
    {
        $texto = str_replace(',', '.', trim($texto));
        if (!preg_match('/^[0-9]{1,5}(\.[0-9]{1,' . $casasDecimais . '})?$/', $texto)) {
            return null;
        }
        return (float) $texto;
    }

    /** Impede que se veja o stock de outro lar ao mudar o id no endereço. */
    private function exigirUtenteDoLar(int $idUtente): void
    {
        $utentes = $this->listarUtentes();
        if (!isset($utentes[$idUtente])) {
            throw new ValidacaoException('Utente não encontrado.');
        }
    }
}
