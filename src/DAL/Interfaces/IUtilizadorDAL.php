<?php

declare(strict_types=1);

namespace App\DAL\Interfaces;

use App\Model\Utilizador;

interface IUtilizadorDAL
{
    /** Devolve a conta com o nome e o estado do lar, ou null se não existir. */
    public function obterPorNomeUtilizador(string $nomeUtilizador): ?Utilizador;

    public function obterPorId(int $idUtilizador): ?Utilizador;

    /** Guarda a data e hora atuais como último login. */
    public function registarUltimoLogin(int $idUtilizador): void;

    /** Grava a palavra-passe escolhida pela pessoa, que deixa de ser temporária. */
    public function mudarPassword(int $idUtilizador, string $passwordHash): void;
}
