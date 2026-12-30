<?php

use App\Util\Vista; ?>
<form class="cartao <?= $obrigatorio ? 'login' : '' ?>" action="index.php?p=conta/password" method="post">
    <h2><?= Vista::e($titulo) ?></h2>
    <?php if ($obrigatorio): ?>
        <p class="subtitulo">A sua palavra-passe é temporária. Escolha uma nova para continuar.</p>
    <?php endif; ?>

    <?php if ($feito): ?>
        <div class="mensagem mensagem-ok">&#10003; Palavra-passe mudada.</div>
    <?php elseif ($aviso !== ''): ?>
        <div class="mensagem mensagem-erro">&#10007; <?= Vista::e($aviso) ?></div>
    <?php endif; ?>

    <?php if (!$obrigatorio): ?>
        <div class="campo">
            <label for="password_atual">Palavra-passe atual</label>
            <input type="password" id="password_atual" name="password_atual" size="30" autocomplete="current-password" required>
            <div class="erro"><?= Vista::e($erros['password_atual'] ?? '') ?></div>
        </div>
    <?php endif; ?>
    <div class="campo">
        <label for="password_nova">Palavra-passe nova</label>
        <input type="password" id="password_nova" name="password_nova" size="30" autocomplete="new-password" required>
        <div class="ajuda">Pelo menos 8 caracteres, com letras e números.</div>
        <div class="erro"><?= Vista::e($erros['password_nova'] ?? '') ?></div>
    </div>
    <div class="campo">
        <label for="password_repetida">Repita a palavra-passe nova</label>
        <input type="password" id="password_repetida" name="password_repetida" size="30" autocomplete="new-password" required>
        <div class="erro"><?= Vista::e($erros['password_repetida'] ?? '') ?></div>
    </div>
    <input type="submit" class="botao" value="Guardar palavra-passe">
</form>
