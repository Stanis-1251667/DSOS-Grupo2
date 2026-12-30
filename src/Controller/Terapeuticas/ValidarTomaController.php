<?php

declare(strict_types=1);

namespace App\Controller\Terapeuticas;

use App\BLL\TomaBLL;
use App\Exception\ValidacaoException;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Valida uma toma registada e desconta o stock do utente.
 */
final class ValidarTomaController
{
    /** Em GET mostra o resumo e pede a confirmação; em POST valida e volta ao plano. */
    public function validar(): void
    {
        $bll = new TomaBLL(Sessao::utilizador());
        $pedido = array_filter($_GET, 'is_string');
        $idToma = (int) ($pedido['toma'] ?? 0);
        $voltar = ['p' => 'plano', 'utente' => $pedido['utente'] ?? '', 'estado' => $pedido['estado'] ?? ''];
        $toma = null;
        $aviso = '';

        try {
            $toma = $bll->obterPorValidar($idToma);
            $voltar['dia'] = substr($toma->dataHoraPrevista, 0, 10);
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$toma->semStock) {
                $bll->validar($toma);
                header('Location: index.php?' . http_build_query($voltar + ['feito' => 'validada']));
                return;
            }
        } catch (ValidacaoException $e) {
            $toma = null;
            $aviso = $e->getMessage();
        }

        Vista::mostrar('terapeuticas/validar-toma-view', [
            'titulo'   => 'Validar toma',
            'toma'     => $toma,
            'desconta' => $toma !== null && $bll->desconta($toma),
            'destino'  => 'index.php?' . http_build_query($pedido),
            'voltar'   => 'index.php?' . http_build_query($voltar),
            'aviso'    => $aviso,
        ]);
    }
}
