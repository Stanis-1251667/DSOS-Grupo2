<?php

declare(strict_types=1);

namespace App\Controller\Terapeuticas;

use App\BLL\TerapeuticaBLL;
use App\BLL\TomaBLL;
use App\Exception\ValidacaoException;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Histórico das tomas registadas de um utente.
 */
final class HistoricoController
{
    public function mostrar(): void
    {
        $bll = new TomaBLL(Sessao::utilizador());
        $utentes = (new TerapeuticaBLL(Sessao::utilizador()))->listarUtentes();
        $filtros = array_filter($_GET, 'is_string');
        $pedido = (int) ($filtros['utente'] ?? 0);
        $idUtente = isset($utentes[$pedido]) ? $pedido : 0;
        [$de, $ate] = $bll->lerPeriodo($filtros['de'] ?? '', $filtros['ate'] ?? '');

        $tomas = [];
        $aviso = '';
        if ($idUtente !== 0) {
            try {
                $tomas = $bll->historico($idUtente, $de, $ate);
            } catch (ValidacaoException $e) {
                $aviso = $e->getMessage();
            }
        }

        Vista::mostrar('terapeuticas/historico-view', [
            'titulo'   => 'Histórico de tomas',
            'utentes'  => $utentes,
            'idUtente' => $idUtente,
            'de'       => $de,
            'ate'      => $ate,
            'tomas'    => $tomas,
            'aviso'    => $aviso,
        ]);
    }
}
