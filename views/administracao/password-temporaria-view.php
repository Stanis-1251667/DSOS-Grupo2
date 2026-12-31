<?php

use App\Util\Vista; ?>
<h2><?= Vista::e($titulo) ?></h2>
<p class="subtitulo"><?= Vista::e($conta->nome) ?></p>

<div class="cartao">
    <p>Nome de utilizador: <strong><?= Vista::e($conta->nomeUtilizador) ?></strong></p>
    <p>Palavra-passe temporária: <strong><code><?= Vista::e($password) ?></code></strong></p>
    <div class="mensagem mensagem-aviso">
        &#9888; Copie-a agora e entregue-a à pessoa, porque não volta a ser mostrada. No próximo login tem de escolher uma nova.
    </div>
    <a href="index.php?p=contas" class="botao">Voltar às contas</a>
</div>
