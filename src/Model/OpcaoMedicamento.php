<?php

declare(strict_types=1);

namespace App\Model;

use App\Model\Enums\Forma;
use App\Model\Enums\ViaToma;

/**
 * Medicamento ativo que o técnico pode escolher numa terapêutica.
 */
final class OpcaoMedicamento
{
    public int $idMedicamento;
    public string $nome;
    public string $principioAtivo;
    public string $marca;
    public string $dose;
    public ViaToma $viaToma;
    public Forma $forma;

    /** Ex.: Ben-u-ron 500 mg · Paracetamol · Bene Farmacêutica */
    public function descricao(): string
    {
        return "$this->nome $this->dose · $this->principioAtivo · $this->marca";
    }
}
