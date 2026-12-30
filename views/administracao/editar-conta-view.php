<?php

use App\Util\Vista; ?>
<h2><?= Vista::e($titulo) ?></h2>
<p class="subtitulo">
    <?= Vista::e($conta->nomeUtilizador) ?> · <?= $conta->perfil->texto() ?>
    <?= $conta->nomeLar === null ? '' : '· ' . Vista::e($conta->nomeLar) ?>
</p>

<?php if ($aviso !== ''): ?>
    <div class="mensagem mensagem-erro">&#10007; <?= Vista::e($aviso) ?></div>
<?php endif; ?>

<form class="cartao" action="index.php?p=contas/editar&amp;id=<?= $conta->idUtilizador ?>" method="post">
    <div class="campo">
        <label for="nome">Nome *</label>
        <input type="text" id="nome" name="nome" value="<?= Vista::e($valores['nome'] ?? '') ?>" size="60" maxlength="100">
        <div class="erro"><?= Vista::e($erros['nome'] ?? '') ?></div>
    </div>
    <div class="campo">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= Vista::e($valores['email'] ?? '') ?>" size="30" maxlength="100">
        <div class="erro"><?= Vista::e($erros['email'] ?? '') ?></div>
    </div>

    <div class="acoes">
        <input type="submit" class="botao" value="Guardar conta">
        <a href="index.php?p=contas" class="botao botao-secundario">Cancelar</a>
    </div>
</form>
