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
    <form class="cartao" action="index.php?p=contas/repor-password&amp;id=<?= $conta->idUtilizador ?>" method="post">
        <p>A palavra-passe atual deixa de funcionar e aparece uma temporária, para entregar à pessoa. Se estiver com a sessão aberta, tem de entrar de novo.</p>

        <div class="acoes">
            <input type="submit" class="botao" value="Repor palavra-passe">
            <a href="index.php?p=contas" class="botao botao-secundario">Cancelar</a>
        </div>
    </form>
<?php endif; ?>
