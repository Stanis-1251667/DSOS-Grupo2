<?php

use App\Util\Sessao;
use App\Util\Vista;

$utilizador = Sessao::utilizador();
$rotaAtual = $_GET['p'] ?? 'inicio';
$menus = require __DIR__ . '/menu.php';
$menu = $menus[$utilizador['perfil'] ?? ''] ?? [];
if (Sessao::temDeMudarPassword()) {
    $menu = []; // ainda não pode abrir nenhuma página
}
$opcaoAtual = '';
foreach ($menu as $paginas) {
    foreach ($paginas as $rota => $texto) {
        $pertence = $rotaAtual === $rota || str_starts_with($rotaAtual, $rota . '/');
        if ($pertence && strlen($rota) > strlen($opcaoAtual)) {
            $opcaoAtual = $rota;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Vista::e($titulo ?? 'Gestão de Terapêuticas') ?> · Rodas &amp; Bengalas</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="<?= $menu === [] ? 'sem-menu' : '' ?>">
    <header>
        <h1>Rodas &amp; Bengalas · Gestão de Terapêuticas</h1>
        <?php if ($utilizador !== null): ?>
            <div class="utilizador">
                <?php if (!empty($utilizador['nome_lar'])): ?>
                    <?= Vista::e($utilizador['nome_lar']) ?> ·
                <?php endif; ?>
                <?= Vista::e($utilizador['nome']) ?> ·
                <a href="index.php?p=sair">Sair</a>
            </div>
        <?php endif; ?>
    </header>

    <?php if ($menu !== []): ?>
        <nav>
            <?php foreach ($menu as $grupo => $paginas): ?>
                <div class="titulo-menu"><?= Vista::e($grupo) ?></div>
                <?php foreach ($paginas as $rota => $texto): ?>
                    <a href="index.php?p=<?= Vista::e($rota) ?>" class="<?= $rota === $opcaoAtual ? 'atual' : '' ?>"><?= Vista::e($texto) ?></a>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>

    <main>
        <?= $conteudo ?>
    </main>
    <script src="js/app.js"></script>
</body>

</html>