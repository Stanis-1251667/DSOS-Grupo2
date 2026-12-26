<?php

use App\Util\Vista; ?>
<h2>Início</h2>
<?php if ($estadoBd['ok']): ?>
    <div class="mensagem mensagem-ok">&#10003; <?= Vista::e($estadoBd['msg']) ?></div>
<?php else: ?>
    <div class="mensagem mensagem-erro">&#10007; <?= Vista::e($estadoBd['msg']) ?></div>
<?php endif; ?>