<?php

declare(strict_types=1);

namespace App\Controller;

use App\BLL\AutenticacaoBLL;
use App\Exception\DataAccessException;
use App\Exception\ValidacaoException;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Início e fim da sessão.
 */
final class LoginController
{
    /** Em GET mostra o formulário; em POST verifica os dados e inicia a sessão. */
    public function entrar(): void
    {
        if (Sessao::autenticado()) {
            header('Location: index.php?p=inicio');
            return;
        }

        $nomeUtilizador = '';
        $erro = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nomeUtilizador = trim($this->texto('username'));
            try {
                $utilizador = (new AutenticacaoBLL())->autenticar($nomeUtilizador, $this->texto('password'));
                Sessao::entrar([
                    'id_utilizador'  => $utilizador->idUtilizador,
                    'nome'           => $utilizador->nome,
                    'perfil'         => $utilizador->perfil->value,
                    'id_lar'         => $utilizador->idLar,
                    'nome_lar'       => $utilizador->nomeLar,
                    'mudar_password' => $utilizador->mudarPassword,
                ]);
                header('Location: index.php?p=inicio');
                return;
            } catch (ValidacaoException $e) {
                $erro = $e->getMessage();
            } catch (DataAccessException) {
                $erro = 'Sem acesso à base de dados. Confirme que o MySQL está ligado, que os scripts da pasta BD'
                    . ' já correram e que o .env está certo.';
            }
        }

        Vista::mostrar('login-view', [
            'titulo'         => 'Iniciar sessão',
            'nomeUtilizador' => $nomeUtilizador,
            'erro'           => $erro,
            'expirou'        => $erro === '' && isset($_GET['expirou']),
            'desativada'     => $erro === '' && isset($_GET['desativada']),
            'reposta'        => $erro === '' && isset($_GET['reposta']),
        ]);
    }

    public function sair(): void
    {
        Sessao::sair();
        header('Location: index.php?p=login');
    }

    /** Valor de um campo do formulário; '' se não vier ou não for texto. */
    private function texto(string $campo): string
    {
        $valor = $_POST[$campo] ?? '';
        return is_string($valor) ? $valor : '';
    }
}
