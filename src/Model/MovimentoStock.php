<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Entrada, saída ou acerto de um stock.
 */
final class MovimentoStock
{
    public ?int $idMovimento = null;
    public int $idStock;
    public ?int $idToma = null;
    public int $idUtilizador;
    public string $tipo;
    public float $quantidade;
    public ?float $precoUnitario = null;
    public string $dataHora;
    public ?string $motivo = null;
    public string $nomeMedicamento;
    public string $dose;
    public string $nomeTecnico;


    public function variacao(): float
    {
        if ($this->tipo === 'SAIDA') {
            return -$this->quantidade;
        }
        return $this->quantidade;
    }
}
