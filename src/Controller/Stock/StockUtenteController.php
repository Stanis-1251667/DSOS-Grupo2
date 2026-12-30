<?php

declare(strict_types=1);

namespace App\Controller\Stock;

use App\BLL\StockBLL;
use App\Exception\AcessoRecusadoException;
use App\Exception\ValidacaoException;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Stock e últimos movimentos de um utente.
 */
final class StockUtenteController
{
    public function mostrar(): void
    {
        try {
            $bll = new StockBLL(Sessao::utilizador());
        } catch (AcessoRecusadoException $e) {
            http_response_code(403);
            echo Vista::e($e->getMessage());
            return;
        }

        $idUtente = (int) ($_GET['utente'] ?? 0);
        $utentes = $bll->listarUtentes();
        $stocks = [];
        $movimentos = [];
        $erro = '';

        if ($idUtente !== 0) {
            try {
                $stocks = $bll->listarPorUtente($idUtente);
                $movimentos = $bll->listarMovimentos($idUtente);
            } catch (ValidacaoException $e) {
                $erro = $e->getMessage();
            }
        }

        Vista::mostrar('stock/stock-utente-view', [
            'titulo'     => 'Stock do utente',
            'utentes'    => $utentes,
            'idUtente'   => $idUtente,
            'nomeUtente' => $utentes[$idUtente] ?? '',
            'stocks'     => $stocks,
            'movimentos' => $movimentos,
            'erro'       => $erro,
        ]);
    }
}
