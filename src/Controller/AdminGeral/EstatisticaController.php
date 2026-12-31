<?php

declare(strict_types=1);

namespace App\Controller\AdminGeral;

use App\BLL\EstatisticaBLL;
use App\Exception\ValidacaoException;
use App\Util\Vista;

/**
 * Estatísticas de todos os lares: utentes, tomas não administradas, tomas SOS e medicamentos mais usados.
 */
final class EstatisticaController
{
    public function mostrar(): void
    {
        $bll = new EstatisticaBLL();
        $filtros = array_filter($_GET, 'is_string');
        $estatisticas = null;
        $aviso = '';

        try {
            $estatisticas = $bll->calcular($filtros);
            // Os campos das datas mostram sempre o período usado, mesmo quando não foi escolhido.
            $filtros['de'] = $estatisticas->de;
            $filtros['ate'] = $estatisticas->ate;
        } catch (ValidacaoException $e) {
            $aviso = $e->getMessage();
        }

        Vista::mostrar('admingeral/estatisticas-view', [
            'titulo'       => 'Estatísticas',
            'lares'        => $bll->lares(),
            'filtros'      => $filtros,
            'estatisticas' => $estatisticas,
            'aviso'        => $aviso,
        ]);
    }
}
