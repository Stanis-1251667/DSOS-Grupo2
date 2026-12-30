<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Quantidade que um utente tem de um medicamento.
 */
final class Stock
{
    public ?int $idStock = null;
    public int $idUtente;
    public string $nomeUtente = '';
    public int $idMedicamento;
    public string $nomeMedicamento;
    public string $dose;
    public float $quantidade = 0;
    public float $quantidadeMinima = 0;
    public ?float $precoUnitario = null;
    public ?string $dataEncomenda = null;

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
