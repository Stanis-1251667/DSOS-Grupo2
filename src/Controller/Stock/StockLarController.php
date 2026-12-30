<?php

declare(strict_types=1);

namespace App\Controller\Stock;

use App\BLL\StockBLL;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Stock geral do lar e a quantidade que pertence a cada utente.
 */
final class StockLarController
{
    public function mostrar(): void
    {
        $utilizador = Sessao::utilizador();
        $bll = new StockBLL($utilizador);

        $pesquisa = $_GET['pesquisa'] ?? '';
        if (!is_string($pesquisa)) {
            $pesquisa = '';
        }
        $idMedicamento = (int) ($_GET['medicamento'] ?? 0);

        Vista::mostrar('stock/stock-lar-view', [
            'titulo'        => 'Stock do lar',
            'nomeLar'       => $utilizador['nome_lar'],
            'pesquisa'      => trim($pesquisa),
            'totais'        => $bll->listarStockDoLar(trim($pesquisa)),
            'idMedicamento' => $idMedicamento,
            'stocks'        => $bll->listarPorMedicamento($idMedicamento),
        ]);
    }
}
