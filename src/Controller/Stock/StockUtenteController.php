<?php

declare(strict_types=1);

namespace App\Controller\Stock;

use App\BLL\StockBLL;
use App\Exception\AcessoRecusadoException;
use App\Exception\ValidacaoException;
use App\Util\Sessao;
use App\Util\Vista;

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

    private function mostrarPagina(StockBLL $bll, int $idUtente, string $erro = '', array $dados = []): void
    {
        $utentes = $bll->listarUtentes();
        $stocks = [];
        $movimentos = [];
        $medicamentos = [];
        $despesa = null;
        $meses = $bll->listarMeses();
        $mes = $_GET['mes'] ?? '';
        if (!in_array($mes, $meses, true)) {
            $mes = $meses[0];
        }

        if (isset($utentes[$idUtente])) {
            $stocks = $bll->listarPorUtente($idUtente);
            $movimentos = $bll->listarMovimentos($idUtente);
            $medicamentos = $bll->listarMedicamentos($idUtente);
            $despesa = $bll->calcularDespesa($idUtente, $mes);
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
        } elseif ($feito === 'usado') {
            $mensagem = 'Toma validada com o stock de outro utente.';
        }

        Vista::mostrar('stock/stock-utente-view', [
            'titulo'       => 'Stock do utente',
            'utentes'      => $utentes,
            'idUtente'     => $idUtente,
            'nomeUtente'   => $utentes[$idUtente] ?? '',
            'stocks'       => $stocks,
            'movimentos'   => $movimentos,
            'medicamentos' => $medicamentos,
            'despesa'      => $despesa,
            'meses'        => $meses,
            'mes'          => $mes,
            'valores'      => $dados,
            'mensagem'     => $mensagem,
            'erro'         => $erro,
        ]);
    }
}
