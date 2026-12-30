<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Quantidade que um utente tem de um medicamento.
 */
final class Stock
{
    public ?int $idStock = null; // null enquanto não está gravado
    public int $idUtente;
    public int $idMedicamento;
    public string $nomeMedicamento;
    public string $dose;
    public float $quantidade = 0;
    public float $quantidadeMinima = 0;
    public ?float $precoUnitario = null; // o da última entrada
    public ?string $dataEncomenda = null; // null se não está encomendado

    public function estado(): string
    {
        if ($this->quantidade <= 0) {
            return 'esgotado';
        }
        if ($this->quantidade <= $this->quantidadeMinima) {
            return 'baixo';
        }
        return 'ok';
    }
}
