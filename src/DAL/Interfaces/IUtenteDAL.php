<?php

declare(strict_types=1);

namespace App\DAL\Interfaces;

use App\Model\Utente;

interface IUtenteDAL
{
    /**
     * Utentes com o texto no nome ou no número de utente. Um filtro a null não conta.
     * $ativo: true para os ativos, false para os desativados.
     */
    public function pesquisar(string $texto, ?bool $ativo, ?int $idLar): array;

    public function procurarPorId(int $idUtente): ?Utente;

    public function procurarPorNumero(string $numeroUtente): ?Utente;

    /** Grava um utente novo e devolve o id. */
    public function inserir(Utente $utente): int;

    /** Atualiza os dados do utente. Não muda o lar. */
    public function atualizar(Utente $utente): void;

    public function mudarLar(int $idUtente, int $idLar): void;

    /** Desativa ou reativa um utente. */
    public function mudarEstado(int $idUtente, bool $ativo): void;

    public function contarTerapeuticasAtivas(int $idUtente): int;

    /** Lares ativos, no formato id => nome. */
    public function listarLaresAtivos(): array;
}
