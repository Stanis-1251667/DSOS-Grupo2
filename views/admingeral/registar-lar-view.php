<?php

use App\Util\Vista; ?>
<h2><?= Vista::e($titulo) ?></h2>
<p class="subtitulo">Os campos com * são obrigatórios.</p>

<?php if ($aviso !== ''): ?>
    <div class="mensagem mensagem-erro">&#10007; <?= Vista::e($aviso) ?></div>
<?php endif; ?>

<form class="cartao" action="<?= Vista::e($destino) ?>" method="post">
    <div class="campo">
        <label for="nome">Nome *</label>
        <input type="text" id="nome" name="nome" value="<?= Vista::e($valores['nome'] ?? '') ?>" size="60" maxlength="100">
        <div class="erro"><?= Vista::e($erros['nome'] ?? '') ?></div>
    </div>
    <div class="campo">
        <label for="morada">Morada *</label>
        <input type="text" id="morada" name="morada" value="<?= Vista::e($valores['morada'] ?? '') ?>" size="60" maxlength="200">
        <div class="erro"><?= Vista::e($erros['morada'] ?? '') ?></div>
    </div>
    <div class="linha-campos">
        <div class="campo">
            <label for="codigo_postal">Código postal *</label>
            <input type="text" id="codigo_postal" name="codigo_postal" value="<?= Vista::e($valores['codigo_postal'] ?? '') ?>" size="12" placeholder="0000-000">
            <div class="erro"><?= Vista::e($erros['codigo_postal'] ?? '') ?></div>
        </div>
        <div class="campo">
            <label for="localidade">Localidade *</label>
            <input type="text" id="localidade" name="localidade" value="<?= Vista::e($valores['localidade'] ?? '') ?>" size="30" maxlength="60">
            <div class="erro"><?= Vista::e($erros['localidade'] ?? '') ?></div>
        </div>
    </div>
    <div class="linha-campos">
        <div class="campo">
            <label for="telefone">Telefone</label>
            <input type="tel" id="telefone" name="telefone" value="<?= Vista::e($valores['telefone'] ?? '') ?>" size="12">
            <div class="erro"><?= Vista::e($erros['telefone'] ?? '') ?></div>
        </div>
        <div class="campo">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= Vista::e($valores['email'] ?? '') ?>" size="30" maxlength="100">
            <div class="erro"><?= Vista::e($erros['email'] ?? '') ?></div>
        </div>
    </div>

    <div class="acoes">
        <input type="submit" class="botao" value="Guardar lar">
        <a href="index.php?p=lares" class="botao botao-secundario">Cancelar</a>
    </div>
</form>
