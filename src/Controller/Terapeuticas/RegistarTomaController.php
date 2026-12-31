<?php

declare(strict_types=1);

namespace App\Controller\Terapeuticas;

use App\BLL\TomaBLL;
use App\Exception\CamposInvalidosException;
use App\Exception\ValidacaoException;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Regista uma toma pendente do plano do dia como administrada ou não administrada.
 */
final class RegistarTomaController
{
    public function administrar(): void
    {
        $this->registar(true);
    }

    public function naoAdministrar(): void
    {
        $this->registar(false);
    }

    /** Em GET mostra o formulário; em POST valida, grava e volta ao plano. */
    private function registar(bool $administrada): void
    {
        $bll = new TomaBLL(Sessao::utilizador());
        $pedido = array_filter($_GET, 'is_string');
        $prevista = $pedido['prevista'] ?? '';
        // Volta ao plano com o dia e os filtros que lá estavam.
        $voltar = [
            'p'      => 'plano',
            'dia'    => $bll->lerDia(substr($prevista, 0, 10)),
            'utente' => $pedido['utente'] ?? '',
            'estado' => $pedido['estado'] ?? '',
        ];

        $toma = null;
        $valores = ['data_hora_real' => date('Y-m-d\TH:i')];
        $aviso = '';
        $erros = [];

        try {
            $toma = $bll->obterPendente((int) ($pedido['terapeutica'] ?? 0), $prevista);
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $valores = array_filter($_POST, 'is_string');
                if ($administrada) {
                    $bll->administrar($toma, $_POST);
                } else {
                    $bll->naoAdministrar($toma, $_POST);
                }
                $feito = $administrada ? 'administrada' : 'nao-administrada';
                header('Location: index.php?' . http_build_query($voltar + ['feito' => $feito]));
                return;
            }
        } catch (CamposInvalidosException $e) {
            $aviso = $e->getMessage();
            $erros = $e->getErros();
        } catch (ValidacaoException $e) {
            // Já não se pode registar: mostra só o aviso e o botão para voltar.
            $toma = null;
            $aviso = $e->getMessage();
        }

        Vista::mostrar('terapeuticas/registar-toma-view', [
            'titulo'       => $administrada ? 'Administrar toma' : 'Toma não administrada',
            'administrada' => $administrada,
            'toma'         => $toma,
            'destino'      => 'index.php?' . http_build_query($pedido),
            'voltar'       => 'index.php?' . http_build_query($voltar),
            'valores'      => $valores,
            'aviso'        => $aviso,
            'erros'        => $erros,
        ]);
    }
}
