<?php

use App\Util\Vista; ?>
<h2><?= Vista::e($titulo) ?></h2>
<p class="subtitulo"><?= Vista::e($lar->nome) ?> · <?= Vista::e($lar->localidade) ?></p>

<form class="cartao" action="<?= Vista::e($destino) ?>" method="post">
    <p>
        Administrador: <strong><?= Vista::e($lar->administrador ?? 'nenhum') ?></strong> ·
        Técnicos ativos: <strong><?= $lar->totalTecnicos ?></strong> ·
        Utentes ativos: <strong><?= $lar->totalUtentes ?></strong>
    </p>
    <?php if ($reativar): ?>
        <p>Depois de reativado, as contas ativas deste lar voltam a poder entrar na aplicação.</p>
    <?php else: ?>
        <p>Depois de desativado, as contas deste lar deixam de poder entrar na aplicação. Nada é apagado e o lar pode ser reativado.</p>
    <?php endif; ?>

    <div class="acoes">
        <input type="submit" class="botao" value="<?= $reativar ? 'Reativar' : 'Desativar' ?>">
        <a href="index.php?p=lares" class="botao botao-secundario">Cancelar</a>
    </div>
</form>
