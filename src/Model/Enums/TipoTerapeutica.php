<?php

declare(strict_types=1);

namespace App\Model\Enums;

/** FIXA tem horas e dias marcados; SOS só se toma quando é preciso. */
enum TipoTerapeutica: string
{
    case FIXA = 'FIXA';
    case SOS = 'SOS';
}
