<?php use App\Util\Vista; ?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= Vista::e($titulo ?? 'Gestão de Terapêuticas') ?> · Rodas &amp; Bengalas</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="topo">
    <div class="container">
      <a href="index.php" class="marca">Rodas &amp; Bengalas</a>
    </div>
  </header>
  <main class="container">
    <?= $conteudo ?>
  </main>
  <script src="js/app.js"></script>
</body>
</html>
