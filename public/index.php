<?php
require_once __DIR__ . '/../src/db.php';

try {
    db()->query('SELECT 1');
    $estadoBd = ['ok' => true, 'msg' => 'Ligação à base de dados OK.'];
} catch (Throwable $e) {
    $estadoBd = ['ok' => false, 'msg' => 'Sem ligação à base de dados: ' . $e->getMessage()];
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestão de Terapêuticas</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="container">
    <h1>Gestão de Terapêuticas</h1>
    <p>Rodas &amp; Bengalas, SA</p>
    <p class="estado <?= $estadoBd['ok'] ? 'ok' : 'erro' ?>">
      <?= htmlspecialchars($estadoBd['msg']) ?>
    </p>
  </main>
  <script src="js/app.js"></script>
</body>
</html>
