<?php

declare(strict_types=1);

namespace App\Controller;

use App\DAL\ConexaoBD;
use App\Util\Vista;

/**
 * Página inicial. Mostra se a ligação à base de dados está a funcionar.
 */
final class InicioController
{
    public function mostrar(): void
    {
        try {
            ConexaoBD::testarLigacao();
            $estadoBd = ['ok' => true, 'msg' => 'Ligação à base de dados OK.'];
        } catch (\Throwable $e) {
            $estadoBd = ['ok' => false, 'msg' => $e->getMessage()];
        }

        Vista::mostrar('inicio-view', ['titulo' => 'Início', 'estadoBd' => $estadoBd]);
    }
}
