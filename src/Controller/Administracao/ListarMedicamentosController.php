<?php

declare(strict_types=1);

namespace App\Controller\Administracao;

use App\BLL\MedicamentoBLL;
use App\Exception\AcessoRecusadoException;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Lista dos medicamentos, comuns a todos os lares.
 */
final class ListarMedicamentosController
{
    public function mostrar(): void
    {
        try {
            $bll = new MedicamentoBLL(Sessao::utilizador());
        } catch (AcessoRecusadoException $e) {
            http_response_code(403);
            echo Vista::e($e->getMessage());
            return;
        }

        $mensagem = '';
        $feito = $_GET['feito'] ?? '';
        if ($feito === 'registado') {
            $mensagem = 'Medicamento registado.';
        } elseif ($feito === 'editado') {
            $mensagem = 'Alterações guardadas.';
        }

        Vista::mostrar('administracao/listar-medicamentos-view', [
            'titulo'       => 'Medicamentos',
            'medicamentos' => $bll->listar(),
            'podeGerir'    => $bll->podeGerir(),
            'mensagem'     => $mensagem,
        ]);
    }
}
