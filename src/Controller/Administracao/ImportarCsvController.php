<?php

declare(strict_types=1);

namespace App\Controller\Administracao;

use App\BLL\ImportacaoCsvBLL;
use App\Exception\AcessoRecusadoException;
use App\Exception\ValidacaoException;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Importação de medicamentos por CSV.
 * Em GET mostra o formulário; em POST importa o ficheiro e mostra o relatório.
 */
final class ImportarCsvController
{
    public function importar(): void
    {
        try {
            $bll = new ImportacaoCsvBLL(Sessao::utilizador());
        } catch (AcessoRecusadoException $e) {
            http_response_code(403);
            echo Vista::e($e->getMessage());
            return;
        }

        $aviso = '';
        $importacao = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $importacao = $bll->importar($_FILES['ficheiro'] ?? []);
            } catch (ValidacaoException $e) {
                $aviso = $e->getMessage();
            }
        }

        Vista::mostrar('administracao/importar-csv-view', [
            'titulo'     => 'Importar medicamentos por CSV',
            'aviso'      => $aviso,
            'importacao' => $importacao,
        ]);
    }
}
