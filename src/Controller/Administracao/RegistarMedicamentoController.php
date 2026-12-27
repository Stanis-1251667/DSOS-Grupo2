<?php

declare(strict_types=1);

namespace App\Controller\Administracao;

use App\BLL\MedicamentoBLL;
use App\Exception\AcessoRecusadoException;
use App\Exception\CamposInvalidosException;
use App\Exception\MedicamentoRepetidoException;
use App\Exception\ValidacaoException;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Formulário para registar um medicamento novo ou editar um que já existe.
 * Em GET mostra o formulário; em POST valida e grava.
 */
final class RegistarMedicamentoController
{
    public function novo(): void
    {
        $bll = $this->criarBLL();
        if ($bll === null) {
            return;
        }

        $valores = [];
        $aviso = '';
        $erros = [];
        $idReativar = null; // medicamento igual que está desativado

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $valores = array_filter($_POST, 'is_string');
            try {
                $bll->registar($_POST);
                header('Location: index.php?p=medicamentos&feito=registado');
                return;
            } catch (CamposInvalidosException $e) {
                $aviso = $e->getMessage();
                $erros = $e->getErros();
            } catch (MedicamentoRepetidoException $e) {
                $aviso = $e->getMessage();
                if (!$e->getExistente()->ativo) {
                    $idReativar = $e->getExistente()->idMedicamento;
                }
            } catch (ValidacaoException $e) {
                $aviso = $e->getMessage();
            }
        }

        Vista::mostrar('administracao/registar-medicamento-view', [
            'titulo'       => 'Novo medicamento',
            'destino'      => 'index.php?p=medicamentos/novo',
            'valores'      => $valores,
            'aviso'        => $aviso,
            'erros'        => $erros,
            'terapeuticas' => 0,
            'idReativar'   => $idReativar,
        ]);
    }

    public function editar(): void
    {
        $bll = $this->criarBLL();
        if ($bll === null) {
            return;
        }

        $medicamento = $bll->obter((int) ($_GET['id'] ?? 0));
        if ($medicamento === null) {
            http_response_code(404);
            echo 'Medicamento não encontrado.';
            return;
        }

        $valores = [
            'nome'            => $medicamento->nome,
            'principio_ativo' => $medicamento->principioAtivo,
            'marca'           => $medicamento->marca,
            'dose'            => $medicamento->dose,
            'via_toma'        => $medicamento->viaToma->value,
            'forma'           => $medicamento->forma->value,
        ];
        $aviso = '';
        $erros = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Os campos bloqueados não vêm no formulário, por isso mantêm o valor atual.
            $valores = array_merge($valores, array_filter($_POST, 'is_string'));
            try {
                $bll->editar($medicamento, $_POST);
                header('Location: index.php?p=medicamentos&feito=editado');
                return;
            } catch (CamposInvalidosException $e) {
                $aviso = $e->getMessage();
                $erros = $e->getErros();
            } catch (ValidacaoException $e) {
                $aviso = $e->getMessage();
            }
        }

        Vista::mostrar('administracao/registar-medicamento-view', [
            'titulo'       => 'Editar medicamento',
            'destino'      => 'index.php?p=medicamentos/editar&id=' . $medicamento->idMedicamento,
            'valores'      => $valores,
            'aviso'        => $aviso,
            'erros'        => $erros,
            'terapeuticas' => $bll->contarTerapeuticas($medicamento),
            'idReativar'   => null,
        ]);
    }

    /** Devolve null, e responde com acesso recusado, se o perfil não puder gerir medicamentos. */
    private function criarBLL(): ?MedicamentoBLL
    {
        try {
            $bll = new MedicamentoBLL(Sessao::utilizador());
            $bll->exigirGestao();
            return $bll;
        } catch (AcessoRecusadoException $e) {
            http_response_code(403);
            echo Vista::e($e->getMessage());
            return null;
        }
    }
}
