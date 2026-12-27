<?php

declare(strict_types=1);

namespace App\Controller\Administracao;

use App\BLL\UtenteBLL;
use App\Exception\AcessoRecusadoException;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Lista dos utentes do lar, com pesquisa e filtro por estado.
 */
final class ListarUtentesController
{
    public function mostrar(): void
    {
        $utilizador = Sessao::utilizador();
        try {
            $bll = new UtenteBLL($utilizador);
        } catch (AcessoRecusadoException $e) {
            http_response_code(403);
            echo Vista::e($e->getMessage());
            return;
        }

        Vista::mostrar('administracao/listar-utentes-view', [
            'titulo'     => 'Utentes',
            'utentes'    => $bll->pesquisar($_GET),
            'filtros'    => array_filter($_GET, 'is_string'),
            'mostrarLar' => $utilizador['perfil'] === 'ADMIN_GERAL',
            'podeGerir'  => $bll->podeGerir(),
        ]);
    }
}
