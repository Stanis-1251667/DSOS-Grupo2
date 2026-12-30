<?php

declare(strict_types=1);

namespace App\DAL\Interfaces;

/**
 * Acesso aos stocks guardados.
 */
interface IStockDAL
{
    public function listarPorUtente(int $idUtente): array;

    public function listarUtentes(int $idLar): array;

    public function listarMovimentos(int $idUtente, int $maximo): array;

    public function listarMedicamentos(int $idUtente): array;

    public function registarEntrada(int $idUtente, int $idMedicamento, float $quantidade, float $preco, int $idUtilizador): void;
}
