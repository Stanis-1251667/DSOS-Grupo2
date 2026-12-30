<?php

declare(strict_types=1);

namespace App\Controller\Stock;

use App\BLL\StockBLL;
use App\Exception\AcessoRecusadoException;
use App\Exception\ValidacaoException;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Stock e últimos movimentos de um utente, e registo de entradas.
 */
final class StockUtenteController
{
    public function mostrar(): void
    {
        $bll = $this->criarBll();
        if ($bll === null) {
            return;
        }

        $this->mostrarPagina($bll, (int) ($_GET['utente'] ?? 0));
    }

    public function registarEntrada(): void
    {
        $bll = $this->criarBll();
        if ($bll === null) {
            return;
        }

        $idUtente = (int) ($_POST['utente'] ?? 0);
        $dados = array_filter($_POST, 'is_string');
        try {
            $bll->registarEntrada($idUtente, $dados);
            header('Location: index.php?p=stock/utente&utente=' . $idUtente . '&feito=entrada');
        } catch (ValidacaoException $e) {
            $this->mostrarPagina($bll, $idUtente, $e->getMessage(), $dados);
        }
    }

    public function acertar(): void
    {
        $bll = $this->criarBll();
        if ($bll === null) {
            return;
        }

        $idUtente = (int) ($_POST['utente'] ?? 0);
        $dados = array_filter($_POST, 'is_string');
        try {
            $bll->acertar($idUtente, $dados);
            header('Location: index.php?p=stock/utente&utente=' . $idUtente . '&feito=acerto');
        } catch (ValidacaoException $e) {
            $this->mostrarPagina($bll, $idUtente, $e->getMessage(), $dados);
        }
    }

    public function definirMinimo(): void
    {
        $bll = $this->criarBll();
        if ($bll === null) {
            return;
        }

        $idUtente = (int) ($_POST['utente'] ?? 0);
        $dados = array_filter($_POST, 'is_string');
        try {
            $bll->definirMinimo($idUtente, $dados);
            header('Location: index.php?p=stock/utente&utente=' . $idUtente . '&feito=minimo');
        } catch (ValidacaoException $e) {
            $this->mostrarPagina($bll, $idUtente, $e->getMessage());
        }
    }

    /** Devolve null, e mostra o erro 403, se o utilizador não puder gerir stocks. */
    private function criarBll(): ?StockBLL
    {
        try {
            return new StockBLL(Sessao::utilizador());
        } catch (AcessoRecusadoException $e) {
            http_response_code(403);
            echo Vista::e($e->getMessage());
            return null;
        }
    }

    /** @param array $dados o que foi escrito no formulário, para não se perder quando há um erro */
    private function mostrarPagina(StockBLL $bll, int $idUtente, string $erro = '', array $dados = []): void
    {
        $utentes = $bll->listarUtentes();
        $stocks = [];
        $movimentos = [];
        $medicamentos = [];

        if (isset($utentes[$idUtente])) {
            $stocks = $bll->listarPorUtente($idUtente);
            $movimentos = $bll->listarMovimentos($idUtente);
            $medicamentos = $bll->listarMedicamentos($idUtente);
        } elseif ($idUtente !== 0) {
            $erro = 'Utente não encontrado.';
        }

        $mensagem = '';
        $feito = $_GET['feito'] ?? '';
        if ($feito === 'entrada') {
            $mensagem = 'Entrada registada.';
        } elseif ($feito === 'acerto') {
            $mensagem = 'Stock acertado.';
        } elseif ($feito === 'minimo') {
            $mensagem = 'Mínimo guardado.';
        }

        Vista::mostrar('stock/stock-utente-view', [
            'titulo'       => 'Stock do utente',
            'utentes'      => $utentes,
            'idUtente'     => $idUtente,
            'nomeUtente'   => $utentes[$idUtente] ?? '',
            'stocks'       => $stocks,
            'movimentos'   => $movimentos,
            'medicamentos' => $medicamentos,
            'dados'        => $dados,
            'mensagem'     => $mensagem,
            'erro'         => $erro,
        ]);
    }
}
