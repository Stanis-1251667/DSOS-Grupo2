<?php

declare(strict_types=1);

namespace App\Model\Enums;

/** Forma de um medicamento, que é a unidade em que se conta no stock e nas tomas. */
enum Forma: string
{
    case COMPRIMIDO = 'COMPRIMIDO';
    case CAPSULA = 'CAPSULA';
    case AMPOLA = 'AMPOLA';
    case ML = 'ML';
    case GOTA = 'GOTA';
    case SAQUETA = 'SAQUETA';
    case ADESIVO = 'ADESIVO';
    case OUTRA = 'OUTRA';

    /** Texto para mostrar no ecrã. */
    public function texto(): string
    {
        return match ($this) {
            self::COMPRIMIDO => 'Comprimido',
            self::CAPSULA => 'Cápsula',
            self::AMPOLA => 'Ampola',
            self::ML => 'ml',
            self::GOTA => 'Gota',
            self::SAQUETA => 'Saqueta',
            self::ADESIVO => 'Adesivo',
            self::OUTRA => 'Outra',
        };
    }
}
