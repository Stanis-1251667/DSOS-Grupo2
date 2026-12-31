<?php

declare(strict_types=1);

namespace App\Controller\Terapeuticas;

use App\BLL\TerapeuticaBLL;
use App\BLL\TomaBLL;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Plano do dia: as tomas do lar do técnico, por ordem da hora.
 */
final class PlanoController
{
    public function mostrar(): void
    {
        $bll = new TomaBLL(Sessao::utilizador());
        $dia = $bll->lerDia($_GET['dia'] ?? '');
        $filtros = array_filter($_GET, 'is_string');
        $idUtente = (int) ($filtros['utente'] ?? 0);
        $estado = $filtros['estado'] ?? '';
        $tomas = $bll->planoDoDia($dia);
        $visiveis = $bll->filtrar($tomas, $idUtente, $estado);
        if ($bll->podeRegistar($dia)) {
            $bll->marcarSemStock($visiveis);
        }

        Vista::mostrar('terapeuticas/plano-do-dia-view', [
            'titulo'   => 'Plano do dia',
            'dia'      => $dia,
            'utentes'  => (new TerapeuticaBLL(Sessao::utilizador()))->listarUtentes(),
            'idUtente' => $idUtente,
            'estado'   => $estado,
            'resumo'   => $bll->resumir($tomas),
            'tomas'    => $visiveis,
            'vazio'    => $tomas === [],
            'registar' => $bll->podeRegistar($dia),
            'feito'    => $filtros['feito'] ?? '',
        ]);
    }
}
