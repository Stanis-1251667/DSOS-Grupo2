<?php
// Páginas da aplicação: index.php?p=<rota>  ->  [Controlador, método]
// Ao criar um ecrã novo, junta aqui a rota (ex.: 'stock/ver' => [App\Controller\Stock\VerStockController::class, 'mostrar']).

use App\Controller\InicioController;

return [
    'inicio' => [InicioController::class, 'mostrar'],
];
