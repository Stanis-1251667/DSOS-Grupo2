<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Total de um medicamento no lar, somando os stocks de todos os utentes ativos.
 */
final class StockLar
{
    public int $idMedicamento;
    public string $nomeMedicamento;
    public string $dose;
    public float $quantidadeTotal;
    public int $totalUtentes;
    public int $totalAEncomendar;
}
