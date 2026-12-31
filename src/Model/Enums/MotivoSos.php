<?php

declare(strict_types=1);

namespace App\Model\Enums;

/** Porque foi dada uma toma SOS. O valor é o texto que fica guardado e aparece no plano do dia. */
enum MotivoSos: string
{
    case DOR = 'Dor';
    case FEBRE = 'Febre';
    case AGITACAO = 'Agitação';
    case INSONIA = 'Insónia';
    case OUTRO = 'Outro';
}
