<?php

use App\Util\Vista; ?>
<h2>Acesso recusado</h2>
<div class="mensagem mensagem-erro">&#10007; <?= Vista::e($mensagem) ?></div>
<a href="index.php?p=inicio" class="botao">Voltar ao início</a>
