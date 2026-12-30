<?php
// Páginas da aplicação: index.php?p=<rota>  ->  [Controlador, método]
// Ao criar um ecrã novo, junta aqui a rota (ex.: 'stock/ver' => [App\Controller\Stock\VerStockController::class, 'mostrar']).

use App\Controller\InicioController;

return [
    'login' => [App\Controller\LoginController::class, 'entrar'],
    'sair' => [App\Controller\LoginController::class, 'sair'],
    'conta/password' => [App\Controller\MudarPasswordController::class, 'mudar'],
    'inicio' => [InicioController::class, 'mostrar'],
];
