<?php

use App\Util\Vista; ?>
<h2><?= Vista::e($titulo) ?></h2>
<div class="mensagem mensagem-erro">✖ <?= Vista::e($aviso) ?></div>
<a href="index.php?p=terapeuticas" class="botao botao-secundario">Voltar às terapêuticas</a>
