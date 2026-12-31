<?php

declare(strict_types=1);

namespace App\Controller\Terapeuticas;

use App\BLL\TerapeuticaBLL;
use App\BLL\TomaBLL;
use App\Exception\CamposInvalidosException;
use App\Exception\ValidacaoException;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Regista uma toma SOS, fora dos horários.
 */
final class TomaSosController
{
    /** Em GET escolhe-se o utente e mostra-se o formulário; em POST grava e abre o plano desse dia. */
    public function registar(): void
    {
        $bll = new TomaBLL(Sessao::utilizador());
        $utentes = (new TerapeuticaBLL(Sessao::utilizador()))->listarUtentes();
        $pedido = is_string($_GET['utente'] ?? '') ? (int) ($_GET['utente'] ?? 0) : 0;
        $idUtente = isset($utentes[$pedido]) ? $pedido : 0;
        $valores = ['data_hora_real' => date('Y-m-d\TH:i')];
        $aviso = '';
        $erros = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $valores = array_filter($_POST, 'is_string');
            try {
                $toma = $bll->registarSos($idUtente, $_POST);
                header('Location: index.php?' . http_build_query([
                    'p'     => 'plano',
                    'dia'   => substr($toma->dataHoraReal, 0, 10),
                    'feito' => 'sos',
                ]));
                return;
            } catch (CamposInvalidosException $e) {
                $aviso = $e->getMessage();
                $erros = $e->getErros();
            } catch (ValidacaoException $e) {
                $aviso = $e->getMessage();
            }
        }

        $terapeuticas = $bll->listarTerapeuticasSos($idUtente);
        $escolhida = (int) ($valores['id_terapeutica'] ?? 0);
        // Com uma só terapêutica não há nada para escolher.
        if (!isset($terapeuticas[$escolhida])) {
            $escolhida = count($terapeuticas) === 1 ? array_key_first($terapeuticas) : 0;
        }

        Vista::mostrar('terapeuticas/registar-sos-view', [
            'titulo'       => 'Registar toma SOS',
            'utentes'      => $utentes,
            'idUtente'     => $idUtente,
            'terapeuticas' => $terapeuticas,
            'escolhida'    => $escolhida,
            'valores'      => $valores,
            'aviso'        => $aviso,
            'erros'        => $erros,
        ]);
    }
}
