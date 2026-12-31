<?php

declare(strict_types=1);

namespace App\Controller\Terapeuticas;

use App\BLL\TerapeuticaBLL;
use App\Exception\CamposInvalidosException;
use App\Exception\ValidacaoException;
use App\Model\Enums\EstadoTerapeutica;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Suspende, retoma ou termina uma terapêutica, com um motivo.
 */
final class EstadoTerapeuticaController
{
    public function suspender(): void
    {
        $this->mudar(EstadoTerapeutica::SUSPENSA, 'Suspender terapêutica', 'suspensa');
    }

    public function retomar(): void
    {
        $this->mudar(EstadoTerapeutica::ATIVA, 'Retomar terapêutica', 'retomada');
    }

    public function terminar(): void
    {
        $this->mudar(EstadoTerapeutica::TERMINADA, 'Terminar terapêutica', 'terminada');
    }

    /** Em GET pede o motivo; em POST muda o estado e volta à lista. */
    private function mudar(EstadoTerapeutica $novo, string $titulo, string $feito): void
    {
        $bll = new TerapeuticaBLL(Sessao::utilizador());
        $aviso = '';
        $erros = [];
        try {
            $terapeutica = $bll->obterPorMudar(is_string($_GET['id'] ?? '') ? (int) ($_GET['id'] ?? 0) : 0);
            if (!$terapeutica->estado->podePassarA($novo)) {
                throw new ValidacaoException('A terapêutica já está nesse estado.');
            }
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $bll->mudarEstado($terapeutica, $novo, $_POST);
                header('Location: index.php?p=terapeuticas&utente=' . $terapeutica->idUtente . '&feito=' . $feito);
                return;
            }
        } catch (CamposInvalidosException $e) {
            $aviso = $e->getMessage();
            $erros = $e->getErros();
        } catch (ValidacaoException $e) {
            Vista::mostrar('terapeuticas/terapeutica-fechada-view', ['titulo' => $titulo, 'aviso' => $e->getMessage()]);
            return;
        }

        Vista::mostrar('terapeuticas/estado-terapeutica-view', [
            'titulo'      => $titulo,
            'terapeutica' => $terapeutica,
            'novo'        => $novo,
            'motivo'      => is_string($_POST['motivo'] ?? '') ? $_POST['motivo'] ?? '' : '',
            'aviso'       => $aviso,
            'erros'       => $erros,
        ]);
    }
}
