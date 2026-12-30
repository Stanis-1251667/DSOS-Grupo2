<?php
// Único ponto de entrada: escolhe o controlador pela rota (?p=...).

use App\Util\Sessao;

require_once __DIR__ . '/../src/bootstrap.php';

$rotas = require RAIZ . '/src/rotas.php';
$rota = $_GET['p'] ?? 'inicio';

// Sem sessão iniciada só se abre o login.
if ($rota !== 'login' && !Sessao::autenticado()) {
    header('Location: index.php?p=login' . (Sessao::expirou() ? '&expirou=1' : ''));
    exit;
}

if (!is_string($rota) || !isset($rotas[$rota])) {
    http_response_code(404);
    echo 'Página não encontrada.';
    exit;
}

[$controlador, $metodo] = $rotas[$rota];
(new $controlador())->$metodo();
