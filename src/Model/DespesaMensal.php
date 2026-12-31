<?php

declare(strict_types=1);

namespace App\Model;

final class DespesaMensal
{
    public float $entradas;
    public float $usado;
    public float $cedido;

    public function total(): float
    {
        return $this->entradas + $this->usado - $this->cedido;
    }
}
