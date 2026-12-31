<?php

declare(strict_types=1);

namespace App\Controller\Stock;

use App\BLL\StockBLL;
use App\Exception\ValidacaoException;
use App\Util\Sessao;
use App\Util\Vista;

final class EncomendaController
{
    private StockBLL $bll;

    public function __construct()
    {
        $this->bll = new StockBLL(Sessao::utilizador());
    }

    public function mostrar(): void
    {
        $this->mostrarPagina();
    }

    public function marcar(): void
    {
        $this->mudarEncomenda(true);
    }

    public function anular(): void
    {
        $this->mudarEncomenda(false);
    }

    private function mudarEncomenda(bool $encomendado): void
    {
        try {
            $this->bll->mudarEncomenda((int) ($_POST['stock'] ?? 0), $encomendado);
            header('Location: index.php?p=stock/encomendar&feito=' . ($encomendado ? 'marcado' : 'anulado'));
        } catch (ValidacaoException $e) {
            $this->mostrarPagina($e->getMessage());
        }
    }

    private function mostrarPagina(string $erro = ''): void
    {
        $mensagem = '';
        $feito = $_GET['feito'] ?? '';
        if ($feito === 'marcado') {
            $mensagem = 'Medicamento marcado como encomendado.';
        } elseif ($feito === 'anulado') {
            $mensagem = 'Encomenda anulada.';
        }

        Vista::mostrar('stock/encomendar-view', [
            'titulo'   => 'A encomendar',
            'stocks'   => $this->bll->listarAEncomendar(),
            'mensagem' => $mensagem,
            'erro'     => $erro,
        ]);
    }
}
