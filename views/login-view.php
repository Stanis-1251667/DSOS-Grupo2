<?php

use App\Util\Vista; ?>
<form class="cartao login" action="index.php?p=login" method="post">
    <h2>Iniciar sessão</h2>
    <p class="subtitulo">Entre com a sua conta.</p>

    <?php if ($erro !== ''): ?>
        <div class="mensagem mensagem-erro">&#10007; <?= Vista::e($erro) ?></div>
    <?php elseif ($expirou): ?>
        <div class="mensagem mensagem-aviso">&#9888; A sessão terminou após 30 minutos sem atividade. Entre de novo.</div>
    <?php elseif ($desativada): ?>
        <div class="mensagem mensagem-aviso">&#9888; A sua conta foi desativada. Fale com o administrador.</div>
    <?php elseif ($reposta): ?>
        <div class="mensagem mensagem-aviso">&#9888; A sua palavra-passe foi reposta. Entre com a temporária que o administrador lhe der.</div>
    <?php endif; ?>

    <div class="campo">
        <label for="username">Nome de utilizador</label>
        <input type="text" id="username" name="username" value="<?= Vista::e($nomeUtilizador) ?>" autocomplete="username" required <?= $nomeUtilizador === '' ? 'autofocus' : '' ?>>
    </div>
    <div class="campo">
        <label for="password">Palavra-passe</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required <?= $nomeUtilizador !== '' ? 'autofocus' : '' ?>>
    </div>
    <input type="submit" class="botao" value="Entrar">
</form>
