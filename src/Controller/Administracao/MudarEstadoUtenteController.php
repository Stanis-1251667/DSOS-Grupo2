<?php

declare(strict_types=1);

namespace App\Controller\Administracao;

use App\BLL\UtenteBLL;
use App\Exception\AcessoRecusadoException;
use App\Exception\ValidacaoException;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Desativa ou reativa um utente.
 * Em GET pede a confirmação; em POST muda o estado.
 */
final class MudarEstadoUtenteController
{
    public function desativar(): void
    {
        $this->mudar(false);
    }

    public function reativar(): void
    {
        $this->mudar(true);
    }

    private function mudar(bool $ativo): void
    {
        try {
            $bll = new UtenteBLL(Sessao::utilizador());
            $bll->exigirGestao();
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
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $bll->mudarEstado($utente, $ativo);
                header('Location: index.php?p=utentes/ficha&id=' . $utente->idUtente . '&feito=' . ($ativo ? 'reativado' : 'desativado'));
                return;
            }
            // Avisa logo que não se pode desativar, em vez de só depois da confirmação.
            if (!$ativo) {
                $bll->verificarDesativar($utente);
            }
        } catch (ValidacaoException $e) {
            $aviso = $e->getMessage();
        }

        Vista::mostrar('administracao/mudar-estado-utente-view', [
            'titulo'   => $ativo ? 'Reativar utente' : 'Desativar utente',
            'destino'  => 'index.php?p=utentes/' . ($ativo ? 'reativar' : 'desativar') . '&id=' . $utente->idUtente,
            'utente'   => $utente,
            'reativar' => $ativo,
            'aviso'    => $aviso,
        ]);
    }
}
