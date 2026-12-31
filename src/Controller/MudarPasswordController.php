<?php

declare(strict_types=1);

namespace App\Controller;

use App\BLL\AutenticacaoBLL;
use App\Exception\CamposInvalidosException;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Mudar a própria palavra-passe. É obrigatório no primeiro login e depois de ser reposta.
 */
final class MudarPasswordController
{
    /** Em GET mostra o formulário; em POST valida e grava. */
    public function mudar(): void
    {
        $utilizador = Sessao::utilizador();
        $obrigatorio = Sessao::temDeMudarPassword();
        $aviso = '';
        $erros = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                (new AutenticacaoBLL())->mudarPassword($utilizador['id_utilizador'], $_POST);
                Sessao::entrar(['mudar_password' => false] + $utilizador);
                header('Location: index.php?p=' . ($obrigatorio ? 'inicio' : 'conta/password&feito=1'));
                return;
            } catch (CamposInvalidosException $e) {
                $aviso = $e->getMessage();
                $erros = $e->getErros();
            }
        }

        Vista::mostrar('mudar-password-view', [
            'titulo'      => $obrigatorio ? 'Escolher palavra-passe' : 'Mudar palavra-passe',
            'obrigatorio' => $obrigatorio,
            'aviso'       => $aviso,
            'erros'       => $erros,
            'feito'       => $aviso === '' && isset($_GET['feito']),
        ]);
    }
}
