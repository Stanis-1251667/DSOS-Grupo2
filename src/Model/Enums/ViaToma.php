<?php

declare(strict_types=1);

namespace App\Model\Enums;

/** Via de toma de um medicamento. Os valores são os do ENUM da base de dados. */
enum ViaToma: string
{
    case ORAL = 'ORAL';
    case INJETAVEL = 'INJETAVEL';
    case TOPICA = 'TOPICA';
    case INALATORIA = 'INALATORIA';
    case OUTRA = 'OUTRA';

    /** Texto para mostrar no ecrã. */
    public function texto(): string
    {
        return match ($this) {
            self::ORAL => 'Oral',
            self::INJETAVEL => 'Injetável',
            self::TOPICA => 'Tópica',
            self::INALATORIA => 'Inalatória',
            self::OUTRA => 'Outra',
        };
    }
}
