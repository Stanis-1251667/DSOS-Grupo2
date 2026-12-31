<?php

use App\Util\Vista; ?>
<h2><?= Vista::e($titulo) ?></h2>

<form class="cartao" action="<?= Vista::e($destino) ?>" method="post">
    <p><strong><?= Vista::e($medicamento->descricao()) ?></strong></p>

    <?php if ($terapeuticas === 0): ?>
        <p>Não está em nenhuma terapêutica ativa.</p>
    <?php else: ?>
        <p>Está em <?= $terapeuticas ?> <?= $terapeuticas === 1 ? 'terapêutica ativa' : 'terapêuticas ativas' ?>.</p>
    <?php endif; ?>

    <?php if ($reativar): ?>
        <p>Depois de reativado, volta a poder ser escolhido em terapêuticas novas.</p>
    <?php else: ?>
        <p>Depois de desativado, não pode ser escolhido em terapêuticas novas. As que já o usam não mudam.</p>
    <?php endif; ?>

    <div class="acoes">
        <input type="submit" class="botao" value="<?= $reativar ? 'Reativar' : 'Desativar' ?>">
        <a href="index.php?p=medicamentos" class="botao botao-secundario">Cancelar</a>
    </div>
</form>
