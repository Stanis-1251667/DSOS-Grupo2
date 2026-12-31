<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Enums\Perfil;
use App\Util\Sessao;

/**
 * Página inicial: leva cada perfil para a sua primeira página.
 */
final class InicioController
{
    public function mostrar(): void
    {
        $pagina = match (Perfil::from(Sessao::utilizador()['perfil'])) {
            Perfil::ADMIN_GERAL => 'lares',
            Perfil::ADMIN_LAR   => 'contas',
            Perfil::TECNICO     => 'plano',
        };
        header('Location: index.php?p=' . $pagina);
    }
}
