<?php

declare(strict_types=1);

namespace App\Controller\Administracao;

use App\BLL\UtenteBLL;
use App\Exception\AcessoRecusadoException;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Ficha de um utente, com todos os seus dados e as terapêuticas ativas.
 */
final class FichaUtenteController
{
    public function mostrar(): void
    {
        try {
            $bll = new UtenteBLL(Sessao::utilizador());
        } catch (AcessoRecusadoException $e) {
            http_response_code(403);
            echo Vista::e($e->getMessage());
            return;
        }

        // Um utente de outro lar é tratado como se não existisse.
        $utente = $bll->obter((int) ($_GET['id'] ?? 0));
        if ($utente === null) {
            http_response_code(404);
            echo 'Utente não encontrado.';
            return;
        }

        $mensagem = '';
        $feito = $_GET['feito'] ?? '';
        if ($feito === 'registado') {
            $mensagem = 'Utente registado.';
        } elseif ($feito === 'editado') {
            $mensagem = 'Alterações guardadas.';
        } elseif ($feito === 'lar') {
            $mensagem = 'O utente mudou de lar.';
        } elseif ($feito === 'desativado') {
            $mensagem = 'Utente desativado.';
        } elseif ($feito === 'reativado') {
            $mensagem = 'Utente reativado.';
        }

        Vista::mostrar('administracao/ficha-utente-view', [
            'titulo'       => $utente->nome,
            'utente'       => $utente,
            'terapeuticas' => $bll->terapeuticasAtivas($utente),
            'podeGerir'    => $bll->podeGerir(),
            'podeMudarLar' => $bll->podeMudarLar(),
            'mensagem'     => $mensagem,
        ]);
    }
}
