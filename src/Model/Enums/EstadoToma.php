<?php

declare(strict_types=1);

namespace App\Model\Enums;

/** Estado de uma toma registada. Uma toma pendente ainda não existe na base de dados. */
enum EstadoToma: string
{
    case ADMINISTRADA = 'ADMINISTRADA';
    case NAO_ADMINISTRADA = 'NAO_ADMINISTRADA';
}
