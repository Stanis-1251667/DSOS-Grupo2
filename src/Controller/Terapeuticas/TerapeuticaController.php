<?php

declare(strict_types=1);

namespace App\Controller\Terapeuticas;

use App\BLL\TerapeuticaBLL;
use App\Exception\CamposInvalidosException;
use App\Exception\ValidacaoException;
use App\Util\Formato;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Terapêuticas dos utentes do lar do técnico.
 */
final class TerapeuticaController
{
    private TerapeuticaBLL $bll;

    public function __construct()
    {
        $this->bll = new TerapeuticaBLL(Sessao::utilizador());
    }

    /** Escolhe-se o utente e aparecem as suas terapêuticas, incluindo as terminadas. */
    public function listar(): void
    {
        $utentes = $this->bll->listarUtentes();
        $filtros = array_filter($_GET, 'is_string');
        $pedido = (int) ($filtros['utente'] ?? 0);
        $idUtente = isset($utentes[$pedido]) ? $pedido : 0;

        Vista::mostrar('terapeuticas/listar-terapeuticas-view', [
            'titulo'       => 'Utentes e terapêuticas',
            'utentes'      => $utentes,
            'idUtente'     => $idUtente,
            'terapeuticas' => $idUtente === 0 ? [] : $this->bll->listarDoUtente($idUtente),
            'feito'        => $filtros['feito'] ?? '',
        ]);
    }

    /** Em GET mostra o formulário; em POST valida e grava. */
    public function nova(): void
    {
        $valores = [
            'id_utente'   => $_GET['utente'] ?? '',
            'tipo'        => 'FIXA',
            'data_inicio' => date('Y-m-d'),
            'horas'       => ['08:00'],
            'dias'        => ['1', '2', '3', '4', '5', '6', '7'],
        ];
        $aviso = '';
        $erros = [];
        $repetida = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $valores = $_POST;
            try {
                $terapeutica = $this->bll->preparar($_POST);
                // A confirmação só serve para o utente e o medicamento do aviso.
                $chave = $terapeutica->idUtente . '-' . $terapeutica->idMedicamento;
                if (($_POST['confirmar'] ?? '') === $chave || !$this->bll->jaExisteAtiva($terapeutica)) {
                    $this->bll->criar($terapeutica);
                    header('Location: index.php?p=terapeuticas/nova&utente=' . $terapeutica->idUtente . '&feito=criada');
                    return;
                }
                $repetida = $chave;
            } catch (CamposInvalidosException $e) {
                $aviso = $e->getMessage();
                $erros = $e->getErros();
            }
        }

        $this->mostrarFormulario($valores, [
            'titulo'       => 'Nova terapêutica',
            'utentes'      => $this->bll->listarUtentes(),
            'medicamentos' => $this->bll->listarMedicamentos(),
            'editar'       => false,
            'destino'      => 'index.php?p=terapeuticas/nova',
            'voltar'       => 'index.php?p=inicio',
            'criada'       => ($_GET['feito'] ?? '') === 'criada',
            'repetida'     => $repetida,
            'aviso'        => $aviso,
            'erros'        => $erros,
        ]);
    }

    /** O mesmo formulário, preenchido. O utente, o medicamento, o tipo e a data de início não mudam. */
    public function editar(): void
    {
        $aviso = '';
        $erros = [];
        try {
            $terapeutica = $this->bll->obterPorMudar(is_string($_GET['id'] ?? '') ? (int) ($_GET['id'] ?? 0) : 0);
            $fixos = [
                'id_utente'      => (string) $terapeutica->idUtente,
                'id_medicamento' => (string) $terapeutica->idMedicamento,
                'tipo'           => $terapeutica->tipo->value,
                'data_inicio'    => $terapeutica->dataInicio,
            ];
            $valores = $fixos + [
                'quantidade'          => Formato::quantidade($terapeutica->quantidade),
                'horas'               => $terapeutica->horas(),
                'dias'                => array_map('strval', $terapeutica->dias()),
                'max_tomas_dia'       => (string) $terapeutica->maxTomasDia,
                'intervalo_min_horas' => (string) $terapeutica->intervaloMinHoras,
                'data_fim'            => $terapeutica->dataFim ?? '',
                'observacoes'         => $terapeutica->observacoes ?? '',
            ];
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $valores = $fixos + $_POST;
                $this->bll->alterar($terapeutica, $_POST);
                header('Location: index.php?p=terapeuticas&utente=' . $terapeutica->idUtente . '&feito=alterada');
                return;
            }
        } catch (CamposInvalidosException $e) {
            $aviso = $e->getMessage();
            $erros = $e->getErros();
        } catch (ValidacaoException $e) {
            Vista::mostrar('terapeuticas/terapeutica-fechada-view', ['titulo' => 'Editar terapêutica', 'aviso' => $e->getMessage()]);
            return;
        }

        $this->mostrarFormulario($valores, [
            'titulo'       => 'Editar terapêutica',
            'utentes'      => [$terapeutica->idUtente => $terapeutica->nomeUtente],
            'medicamentos' => [$terapeutica->idMedicamento => $terapeutica->medicamento],
            'editar'       => true,
            'destino'      => 'index.php?p=terapeuticas/editar&id=' . $terapeutica->idTerapeutica,
            'voltar'       => 'index.php?p=terapeuticas&utente=' . $terapeutica->idUtente,
            'criada'       => false,
            'repetida'     => '',
            'aviso'        => $aviso,
            'erros'        => $erros,
        ]);
    }

    private function mostrarFormulario(array $valores, array $dados): void
    {
        $listas = [];
        foreach (['horas', 'dias'] as $campo) {
            $lista = $valores[$campo] ?? [];
            $listas[$campo] = is_array($lista) ? array_values(array_filter($lista, 'is_string')) : [];
        }

        Vista::mostrar('terapeuticas/nova-terapeutica-view', $dados + [
            'valores' => array_filter($valores, 'is_string'),
            'horas'   => $listas['horas'] === [] ? [''] : $listas['horas'],
            'dias'    => $listas['dias'],
        ]);
    }
}
