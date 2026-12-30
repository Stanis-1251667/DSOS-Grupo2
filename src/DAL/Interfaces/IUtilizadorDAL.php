<?php

declare(strict_types=1);

namespace App\DAL\Interfaces;

use App\Model\Utilizador;

interface IUtilizadorDAL
{
    /** Devolve a conta com o nome e o estado do lar, ou null se não existir. */
    public function obterPorNomeUtilizador(string $nomeUtilizador): ?Utilizador;

    /** Guarda a data e hora atuais como último login. */
    public function registarUltimoLogin(int $idUtilizador): void;
}
