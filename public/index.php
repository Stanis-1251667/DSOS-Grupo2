<?php
// Único ponto de entrada: escolhe o controlador pela rota (?p=...).

require_once __DIR__ . '/../src/bootstrap.php';

$rotas = require RAIZ . '/src/rotas.php';
$rota = $_GET['p'] ?? 'inicio';

if (!isset($rotas[$rota])) {
    http_response_code(404);
    echo 'Página não encontrada.';
    exit;
}

[$controlador, $metodo] = $rotas[$rota];
(new $controlador())->$metodo();
