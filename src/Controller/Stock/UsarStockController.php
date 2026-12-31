<?php

declare(strict_types=1);

namespace App\Controller\Stock;

use App\BLL\StockBLL;
use App\Exception\ValidacaoException;
use App\Util\Sessao;
use App\Util\Vista;

final class UsarStockController
{
    private StockBLL $bll;

    public function __construct()
    {
        $this->bll = new StockBLL(Sessao::utilizador());
    }

    public function mostrar(): void
    {
        $this->mostrarPagina($_GET);
    }

    public function confirmar(): void
    {
        try {
            $toma = $this->bll->obterTomaSemStock($_POST);
            $this->bll->usarStock($toma, (int) ($_POST['cede'] ?? 0));
            header('Location: index.php?p=stock/utente&utente=' . $toma->idUtente . '&feito=usado');
        } catch (ValidacaoException $e) {
            unset($_POST['cede']);
            $this->mostrarPagina($_POST, $e->getMessage());
        }
    }

    private function mostrarPagina(array $pedido, string $erro = ''): void
    {
        $toma = null;
        $stocks = [];
        $escolhido = null;

        try {
            $toma = $this->bll->obterTomaSemStock($pedido);
            $stocks = $this->bll->listarQuemPodeCeder($toma);
        } catch (ValidacaoException $e) {
            $erro = $e->getMessage();
        }

        foreach ($stocks as $stock) {
            if ($stock->idStock === (int) ($pedido['cede'] ?? 0)) {
                $escolhido = $stock;
            }
        }

        $campos = [];
        if ($toma !== null && $toma->idToma !== null) {
            $campos = ['toma' => $toma->idToma];
        } elseif ($toma !== null) {
            $campos = ['terapeutica' => $toma->idTerapeutica, 'prevista' => $toma->dataHoraPrevista];
        }

        Vista::mostrar('stock/usar-stock-view', [
            'titulo'    => 'Usar stock de outro utente',
            'toma'      => $toma,
            'stocks'    => $stocks,
            'escolhido' => $escolhido,
            'campos'    => $campos,
            'erro'      => $erro,
        ]);
    }
}
