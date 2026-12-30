<?php

declare(strict_types=1);

namespace App\BLL;

use App\DAL\Interfaces\IStockDAL;
use App\DAL\StockDAL;
use App\Exception\AcessoRecusadoException;
use App\Exception\ValidacaoException;

/**
 * Regras dos stocks. Só os técnicos os gerem, e apenas os dos utentes do seu lar.
 */
final class StockBLL
{
    private const MAXIMO_MOVIMENTOS = 10;

    private IStockDAL $dal;
    private int $idLar;

    /** @param array|null $utilizador o utilizador da sessão */
    public function __construct(?array $utilizador, ?IStockDAL $dal = null)
    {
        if ($utilizador === null || $utilizador['perfil'] !== 'TECNICO') {
            throw new AcessoRecusadoException('Não tem permissão para gerir stocks.');
        }

        $this->idLar = (int) $utilizador['id_lar'];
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

    /** Impede que se veja o stock de outro lar ao mudar o id no endereço. */
    private function exigirUtenteDoLar(int $idUtente): void
    {
        $utentes = $this->listarUtentes();
        if (!isset($utentes[$idUtente])) {
            throw new ValidacaoException('Utente não encontrado.');
        }
    }
}
