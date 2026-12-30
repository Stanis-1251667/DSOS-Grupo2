<?php

use App\Util\Vista; ?>
<h2><?= Vista::e($titulo) ?></h2>
<p class="subtitulo">
    <?= Vista::e($conta->nome) ?> (<?= Vista::e($conta->nomeUtilizador) ?>) · <?= $conta->perfil->texto() ?>
    <?= $conta->nomeLar === null ? '' : '· ' . Vista::e($conta->nomeLar) ?>
</p>

<?php if ($aviso !== ''): ?>
    <div class="mensagem mensagem-erro">&#10007; <?= Vista::e($aviso) ?></div>
    <p><a href="index.php?p=contas" class="botao botao-secundario">Voltar às contas</a></p>
<?php else: ?>
    <form class="cartao" action="<?= Vista::e($destino) ?>" method="post">
        <?php if ($reativar): ?>
            <p>Depois de reativada, a pessoa volta a poder entrar com a palavra-passe que tinha.</p>
        <?php else: ?>
            <p>Depois de desativada, a pessoa deixa de poder entrar na aplicação. O histórico mantém-se e a conta pode ser reativada.</p>
        <?php endif; ?>

        <div class="acoes">
            <input type="submit" class="botao" value="<?= $reativar ? 'Reativar' : 'Desativar' ?>">
            <a href="index.php?p=contas" class="botao botao-secundario">Cancelar</a>
        </div>
    </form>
<?php endif; ?>
