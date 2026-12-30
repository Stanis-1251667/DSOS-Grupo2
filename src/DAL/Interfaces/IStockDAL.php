<?php

declare(strict_types=1);

namespace App\DAL\Interfaces;

/**
 * Acesso aos stocks guardados.
 */
interface IStockDAL
{
    public function listarPorUtente(int $idUtente): array;
}
