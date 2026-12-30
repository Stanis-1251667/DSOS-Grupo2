<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Tomas de um lar num período: as que foram registadas e, dessas, as que não foram administradas.
 */
final class TomasLar
{
    public string $nomeLar;
    public bool $larAtivo;
    public int $registadas;
    public int $naoAdministradas;

    /** Percentagem de tomas não administradas, ou null se não houver nenhuma registada. */
    public function percentagem(): ?float
    {
        return $this->registadas === 0 ? null : 100 * $this->naoAdministradas / $this->registadas;
    }
}
