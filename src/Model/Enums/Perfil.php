<?php

declare(strict_types=1);

namespace App\Model\Enums;

/** Perfil de uma conta, que decide o menu e as páginas a que tem acesso. */
enum Perfil: string
{
    case ADMIN_GERAL = 'ADMIN_GERAL';
    case ADMIN_LAR = 'ADMIN_LAR';
    case TECNICO = 'TECNICO';

    public function texto(): string
    {
        return match ($this) {
            self::ADMIN_GERAL => 'Administrador geral',
            self::ADMIN_LAR => 'Administrador do lar',
            self::TECNICO => 'Técnico',
        };
    }
}
