<?php

declare(strict_types=1);

namespace App\Controller\Administracao;

use App\BLL\ImportacaoCsvBLL;
use App\Exception\AcessoRecusadoException;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Histórico das importações de medicamentos por CSV.
 */
final class HistoricoImportacoesController
{
    public function mostrar(): void
    {
        try {
            $bll = new ImportacaoCsvBLL(Sessao::utilizador());
        } catch (AcessoRecusadoException $e) {
            http_response_code(403);
            echo Vista::e($e->getMessage());
            return;
        }

        Vista::mostrar('administracao/historico-importacoes-view', [
            'titulo'      => 'Histórico de importações',
            'importacoes' => $bll->listar(),
        ]);
    }
}
