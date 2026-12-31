<?php

declare(strict_types=1);

namespace App\Model\Enums;

/** Razão para uma toma não ter sido administrada. */
enum MotivoNaoAdministrada: string
{
    case RECUSOU = 'RECUSOU';
    case AUSENTE = 'AUSENTE';
    case VOMITOU = 'VOMITOU';
    case DOSE_PERDIDA = 'DOSE_PERDIDA';
    case INDICACAO_CLINICA = 'INDICACAO_CLINICA';
    case OUTRO = 'OUTRO';

    public function texto(): string
    {
        return match ($this) {
            self::RECUSOU => 'Recusou',
            self::AUSENTE => 'Ausente',
            self::VOMITOU => 'Vomitou',
            self::DOSE_PERDIDA => 'Dose perdida',
            self::INDICACAO_CLINICA => 'Indicação clínica',
            self::OUTRO => 'Outro',
        };
    }
}
