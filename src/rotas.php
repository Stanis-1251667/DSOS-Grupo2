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
use App\Controller\Stock\EncomendaController;
use App\Controller\Stock\StockLarController;
use App\Controller\Stock\StockUtenteController;
use App\Controller\Stock\UsarStockController;

return [
    'login' => [App\Controller\LoginController::class, 'entrar'],
    'sair' => [App\Controller\LoginController::class, 'sair'],
    'conta/password' => [App\Controller\MudarPasswordController::class, 'mudar'],
    'lares' => [App\Controller\AdminGeral\LarController::class, 'listar'],
    'lares/novo' => [App\Controller\AdminGeral\LarController::class, 'novo'],
    'lares/editar' => [App\Controller\AdminGeral\LarController::class, 'editar'],
    'lares/desativar' => [App\Controller\AdminGeral\LarController::class, 'desativar'],
    'lares/reativar' => [App\Controller\AdminGeral\LarController::class, 'reativar'],
    'contas' => [App\Controller\Administracao\ContaController::class, 'listar'],
    'contas/nova' => [App\Controller\Administracao\ContaController::class, 'nova'],
    'contas/editar' => [App\Controller\Administracao\ContaController::class, 'editar'],
    'contas/desativar' => [App\Controller\Administracao\ContaController::class, 'desativar'],
    'contas/reativar' => [App\Controller\Administracao\ContaController::class, 'reativar'],
    'contas/repor-password' => [App\Controller\Administracao\ContaController::class, 'reporPassword'],
    'estatisticas' => [App\Controller\AdminGeral\EstatisticaController::class, 'mostrar'],
    'plano' => [App\Controller\Terapeuticas\PlanoController::class, 'mostrar'],
    'plano/administrar' => [App\Controller\Terapeuticas\RegistarTomaController::class, 'administrar'],
    'plano/nao-administrada' => [App\Controller\Terapeuticas\RegistarTomaController::class, 'naoAdministrar'],
    'terapeuticas/nova' => [App\Controller\Terapeuticas\TerapeuticaController::class, 'nova'],
    'terapeuticas' => [App\Controller\Terapeuticas\TerapeuticaController::class, 'listar'],
    'terapeuticas/editar' => [App\Controller\Terapeuticas\TerapeuticaController::class, 'editar'],
    'terapeuticas/suspender' => [App\Controller\Terapeuticas\EstadoTerapeuticaController::class, 'suspender'],
    'terapeuticas/retomar' => [App\Controller\Terapeuticas\EstadoTerapeuticaController::class, 'retomar'],
    'terapeuticas/terminar' => [App\Controller\Terapeuticas\EstadoTerapeuticaController::class, 'terminar'],
    'stock/utente' => [StockUtenteController::class, 'mostrar'],
    'stock/utente/entrada' => [StockUtenteController::class, 'registarEntrada'],
    'stock/utente/acerto' => [StockUtenteController::class, 'acertar'],
    'stock/utente/minimo' => [StockUtenteController::class, 'definirMinimo'],
    'stock/lar' => [StockLarController::class, 'mostrar'],
    'stock/encomendar' => [EncomendaController::class, 'mostrar'],
    'stock/encomendar/marcar' => [EncomendaController::class, 'marcar'],
    'stock/encomendar/anular' => [EncomendaController::class, 'anular'],
    'stock/usar' => [UsarStockController::class, 'mostrar'],
    'stock/usar/confirmar' => [UsarStockController::class, 'confirmar'],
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
