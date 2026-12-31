<?php
// Arranque da aplicação: carrega as classes, o .env e a sessão.
// Todas as páginas começam com: require_once __DIR__ . '/../src/bootstrap.php';

declare(strict_types=1);

define('RAIZ', dirname(__DIR__));

// No XAMPP o PHP vem com a hora de Berlim, uma hora à frente da base de dados.
date_default_timezone_set('Europe/Lisbon');

// Carrega as classes App\... a partir de src/ (ex.: App\DAL\ConexaoBD -> src/DAL/ConexaoBD.php).
spl_autoload_register(function (string $classe): void {
    $prefixo = 'App\\';
    if (!str_starts_with($classe, $prefixo)) {
        return;
    }
    $ficheiro = __DIR__ . '/' . str_replace('\\', '/', substr($classe, strlen($prefixo))) . '.php';
    if (is_file($ficheiro)) {
        require $ficheiro;
    }
});

App\Util\Env::carregar(RAIZ . '/.env');
App\Util\Sessao::iniciar();
