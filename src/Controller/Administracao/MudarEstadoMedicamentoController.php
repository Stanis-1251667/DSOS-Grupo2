<?php

declare(strict_types=1);

namespace App\Controller\Administracao;

use App\BLL\MedicamentoBLL;
use App\Exception\AcessoRecusadoException;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Desativa ou reativa um medicamento.
 * Em GET pede a confirmação; em POST muda o estado.
 */
final class MudarEstadoMedicamentoController
{
    public function desativar(): void
    {
        $this->mudar(false);
    }

    public function reativar(): void
    {
        $this->mudar(true);
    }

    private function mudar(bool $ativo): void
    {
        try {
            $bll = new MedicamentoBLL(Sessao::utilizador());
            $bll->exigirGestao();
        } catch (AcessoRecusadoException $e) {
            http_response_code(403);
            echo Vista::e($e->getMessage());
            return;
        }

        $medicamento = $bll->obter((int) ($_GET['id'] ?? 0));
        if ($medicamento === null) {
            http_response_code(404);
            echo 'Medicamento não encontrado.';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $bll->mudarEstado($medicamento, $ativo);
            header('Location: index.php?p=medicamentos&feito=' . ($ativo ? 'reativado' : 'desativado'));
            return;
        }

        Vista::mostrar('administracao/mudar-estado-medicamento-view', [
            'titulo'       => $ativo ? 'Reativar medicamento' : 'Desativar medicamento',
            'destino'      => 'index.php?p=medicamentos/' . ($ativo ? 'reativar' : 'desativar') . '&id=' . $medicamento->idMedicamento,
            'medicamento'  => $medicamento,
            'reativar'     => $ativo,
            'terapeuticas' => $bll->contarTerapeuticasAtivas($medicamento),
        ]);
    }
}
