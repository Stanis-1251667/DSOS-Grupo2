<?php

declare(strict_types=1);

namespace App\Model;

use App\Model\Enums\Forma;
use App\Model\Enums\ViaToma;

/**
 * Medicamento do catálogo, comum a todos os lares.
 */
final class Medicamento
{
    public ?int $idMedicamento = null; // null enquanto não está gravado
    public string $nome;
    public string $principioAtivo;
    public string $marca;
    public string $dose;
    public ViaToma $viaToma;
    public Forma $forma;
    public bool $ativo = true;

    /** Ex.: Brufen, Abbott, 400 mg, oral, comprimido */
    public function descricao(): string
    {
        return "$this->nome, $this->marca, $this->dose, "
            . mb_strtolower($this->viaToma->texto()) . ', ' . mb_strtolower($this->forma->texto());
    }
}
