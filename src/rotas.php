<?php
// Páginas da aplicação: index.php?p=<rota>  ->  [Controlador, método]
// Ao criar um ecrã novo, junta aqui a rota (ex.: 'stock/ver' => [App\Controller\Stock\VerStockController::class, 'mostrar']).

use App\Controller\Administracao\FichaUtenteController;
use App\Controller\Administracao\HistoricoImportacoesController;
use App\Controller\Administracao\ImportarCsvController;
use App\Controller\Administracao\ListarMedicamentosController;
use App\Controller\Administracao\ListarUtentesController;
use App\Controller\Administracao\MudarEstadoMedicamentoController;
use App\Controller\Administracao\MudarEstadoUtenteController;
use App\Controller\Administracao\MudarLarUtenteController;
use App\Controller\Administracao\RegistarMedicamentoController;
use App\Controller\Administracao\RegistarUtenteController;
use App\Controller\InicioController;

return [
    'inicio' => [InicioController::class, 'mostrar'],
    'utentes' => [ListarUtentesController::class, 'mostrar'],
    'utentes/ficha' => [FichaUtenteController::class, 'mostrar'],
    'utentes/novo' => [RegistarUtenteController::class, 'novo'],
    'utentes/editar' => [RegistarUtenteController::class, 'editar'],
    'utentes/desativar' => [MudarEstadoUtenteController::class, 'desativar'],
    'utentes/reativar' => [MudarEstadoUtenteController::class, 'reativar'],
    'utentes/mudar-lar' => [MudarLarUtenteController::class, 'mudar'],
    'medicamentos' => [ListarMedicamentosController::class, 'mostrar'],
    'medicamentos/novo' => [RegistarMedicamentoController::class, 'novo'],
    'medicamentos/editar' => [RegistarMedicamentoController::class, 'editar'],
    'medicamentos/desativar' => [MudarEstadoMedicamentoController::class, 'desativar'],
    'medicamentos/reativar' => [MudarEstadoMedicamentoController::class, 'reativar'],
    'medicamentos/importar' => [ImportarCsvController::class, 'importar'],
    'medicamentos/importacoes' => [HistoricoImportacoesController::class, 'mostrar'],
];
