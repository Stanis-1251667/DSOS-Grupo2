<?php

declare(strict_types=1);

namespace App\Model\Enums;

enum EstadoTerapeutica: string
{
    case ATIVA = 'ATIVA';
    case SUSPENSA = 'SUSPENSA';
    case TERMINADA = 'TERMINADA';

    /** Uma terminada já não muda; as outras podem ser suspensas, retomadas ou terminadas. */
    public function podePassarA(self $novo): bool
    {
        return $this !== self::TERMINADA && $this !== $novo;
    }
}
