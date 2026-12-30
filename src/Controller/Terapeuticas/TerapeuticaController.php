<?php

declare(strict_types=1);

namespace App\Controller\Terapeuticas;

use App\BLL\TerapeuticaBLL;
use App\Exception\CamposInvalidosException;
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

        $listas = [];
        foreach (['horas', 'dias'] as $campo) {
            $lista = $valores[$campo] ?? [];
            $listas[$campo] = is_array($lista) ? array_values(array_filter($lista, 'is_string')) : [];
        }

        Vista::mostrar('terapeuticas/nova-terapeutica-view', [
            'titulo'       => 'Nova terapêutica',
            'utentes'      => $this->bll->listarUtentes(),
            'medicamentos' => $this->bll->listarMedicamentos(),
            'valores'      => array_filter($valores, 'is_string'),
            'horas'        => $listas['horas'] === [] ? [''] : $listas['horas'],
            'dias'         => $listas['dias'],
            'criada'       => ($_GET['feito'] ?? '') === 'criada',
            'repetida'     => $repetida,
            'aviso'        => $aviso,
            'erros'        => $erros,
        ]);
    }
}
