<?php

declare(strict_types=1);

namespace App\Controller\Administracao;

use App\BLL\UtenteBLL;
use App\Exception\AcessoRecusadoException;
use App\Exception\ValidacaoException;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Muda um utente de lar. Só para o administrador geral.
 * Em GET mostra os outros lares; em POST muda o lar.
 */
final class MudarLarUtenteController
{
    public function mudar(): void
    {
        try {
            $bll = new UtenteBLL(Sessao::utilizador());
            $bll->exigirMudarLar();
        } catch (AcessoRecusadoException $e) {
            http_response_code(403);
            echo Vista::e($e->getMessage());
            return;
        }

        $utente = $bll->obter((int) ($_GET['id'] ?? 0));
        if ($utente === null) {
            http_response_code(404);
            echo 'Utente não encontrado.';
            return;
        }

        $aviso = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $bll->mudarLar($utente, $_POST);
                header('Location: index.php?p=utentes/ficha&id=' . $utente->idUtente . '&feito=lar');
                return;
            } catch (ValidacaoException $e) {
                $aviso = $e->getMessage();
            }
        }

        Vista::mostrar('administracao/mudar-lar-utente-view', [
            'titulo' => 'Mudar utente de lar',
            'utente' => $utente,
            'lares'  => $bll->outrosLares($utente),
            'aviso'  => $aviso,
        ]);
    }
}
