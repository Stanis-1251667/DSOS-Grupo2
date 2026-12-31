<?php

use App\Model\Enums\Perfil;
use App\Util\Vista; ?>
<h2><?= Vista::e($titulo) ?></h2>
<p class="subtitulo">Os campos com * são obrigatórios. A palavra-passe temporária aparece depois de criar a conta.</p>

<?php if ($aviso !== ''): ?>
    <div class="mensagem mensagem-erro">&#10007; <?= Vista::e($aviso) ?></div>
<?php endif; ?>

<form class="cartao" action="index.php?p=contas/nova" method="post">
    <?php if ($adminGeral): ?>
        <div class="linha-campos">
            <div class="campo">
                <label for="id_lar">Lar *</label>
                <select id="id_lar" name="id_lar">
                    <option value="">Escolha o lar</option>
                    <?php foreach ($lares as $lar): ?>
                        <option value="<?= $lar->idLar ?>" <?= ($valores['id_lar'] ?? '') === (string) $lar->idLar ? 'selected' : '' ?>><?= Vista::e($lar->nome) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="erro"><?= Vista::e($erros['id_lar'] ?? '') ?></div>
            </div>
            <div class="campo">
                <label for="perfil">Perfil *</label>
                <select id="perfil" name="perfil">
                    <?php foreach ([Perfil::TECNICO, Perfil::ADMIN_LAR] as $perfil): ?>
                        <option value="<?= $perfil->value ?>" <?= ($valores['perfil'] ?? '') === $perfil->value ? 'selected' : '' ?>><?= $perfil->texto() ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="erro"><?= Vista::e($erros['perfil'] ?? '') ?></div>
            </div>
        </div>
    <?php endif; ?>
    <div class="campo">
        <label for="nome">Nome *</label>
        <input type="text" id="nome" name="nome" value="<?= Vista::e($valores['nome'] ?? '') ?>" size="60" maxlength="100">
        <div class="erro"><?= Vista::e($erros['nome'] ?? '') ?></div>
    </div>
    <div class="linha-campos">
        <div class="campo">
            <label for="nome_utilizador">Nome de utilizador *</label>
            <input type="text" id="nome_utilizador" name="nome_utilizador" value="<?= Vista::e($valores['nome_utilizador'] ?? '') ?>" size="24" maxlength="50" autocomplete="off">
            <div class="ajuda">Para entrar na aplicação. Ex.: joana.reis</div>
            <div class="erro"><?= Vista::e($erros['nome_utilizador'] ?? '') ?></div>
        </div>
        <div class="campo">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= Vista::e($valores['email'] ?? '') ?>" size="30" maxlength="100">
            <div class="erro"><?= Vista::e($erros['email'] ?? '') ?></div>
        </div>
    </div>

    <div class="acoes">
        <input type="submit" class="botao" value="Criar conta">
        <a href="index.php?p=contas" class="botao botao-secundario">Cancelar</a>
    </div>
</form>
