<?php

use App\Util\Vista; ?>
<h2><?= Vista::e($titulo) ?></h2>
<p class="subtitulo">Os campos com * são obrigatórios.</p>

<?php if ($aviso !== ''): ?>
    <div class="mensagem mensagem-erro">&#10007; <?= Vista::e($aviso) ?></div>
<?php endif; ?>

<form class="cartao" action="<?= Vista::e($destino) ?>" method="post">
    <?php if (count($lares) > 0): ?>
        <div class="campo">
            <label for="id_lar">Lar *</label>
            <select id="id_lar" name="id_lar">
                <option value="">Escolha o lar</option>
                <?php foreach ($lares as $idLar => $nomeLar): ?>
                    <option value="<?= $idLar ?>" <?= ($valores['id_lar'] ?? '') == $idLar ? 'selected' : '' ?>><?= Vista::e($nomeLar) ?></option>
                <?php endforeach; ?>
            </select>
            <div class="erro"><?= Vista::e($erros['id_lar'] ?? '') ?></div>
        </div>
    <?php endif; ?>

    <div class="campo">
        <label for="nome">Nome *</label>
        <input type="text" id="nome" name="nome" value="<?= Vista::e($valores['nome'] ?? '') ?>" size="60" maxlength="100">
        <div class="erro"><?= Vista::e($erros['nome'] ?? '') ?></div>
    </div>
    <div class="linha-campos">
        <div class="campo">
            <label for="data_nascimento">Data de nascimento *</label>
            <input type="date" id="data_nascimento" name="data_nascimento" value="<?= Vista::e($valores['data_nascimento'] ?? '') ?>">
            <div class="erro"><?= Vista::e($erros['data_nascimento'] ?? '') ?></div>
        </div>
        <div class="campo">
            <label for="numero_utente">Número de utente *</label>
            <input type="text" id="numero_utente" name="numero_utente" value="<?= Vista::e($valores['numero_utente'] ?? '') ?>" size="12">
            <div class="erro"><?= Vista::e($erros['numero_utente'] ?? '') ?></div>
        </div>
        <div class="campo">
            <label for="quarto">Quarto</label>
            <input type="text" id="quarto" name="quarto" value="<?= Vista::e($valores['quarto'] ?? '') ?>" size="6" maxlength="10">
            <div class="erro"><?= Vista::e($erros['quarto'] ?? '') ?></div>
        </div>
        <div class="campo">
            <label for="data_entrada">Data de entrada *</label>
            <input type="date" id="data_entrada" name="data_entrada" value="<?= Vista::e($valores['data_entrada'] ?? '') ?>">
            <div class="erro"><?= Vista::e($erros['data_entrada'] ?? '') ?></div>
        </div>
    </div>

    <h3>Contacto de emergência</h3>
    <div class="linha-campos">
        <div class="campo">
            <label for="contacto_nome">Nome</label>
            <input type="text" id="contacto_nome" name="contacto_nome" value="<?= Vista::e($valores['contacto_nome'] ?? '') ?>" size="30" maxlength="100">
            <div class="erro"><?= Vista::e($erros['contacto_nome'] ?? '') ?></div>
        </div>
        <div class="campo">
            <label for="contacto_telefone">Telefone</label>
            <input type="text" id="contacto_telefone" name="contacto_telefone" value="<?= Vista::e($valores['contacto_telefone'] ?? '') ?>" size="12">
            <div class="erro"><?= Vista::e($erros['contacto_telefone'] ?? '') ?></div>
        </div>
    </div>

    <div class="campo">
        <label for="observacoes">Observações</label>
        <textarea id="observacoes" name="observacoes" maxlength="500"><?= Vista::e($valores['observacoes'] ?? '') ?></textarea>
        <div class="erro"><?= Vista::e($erros['observacoes'] ?? '') ?></div>
    </div>

    <div class="acoes">
        <input type="submit" class="botao" value="Guardar utente">
        <a href="index.php?p=utentes" class="botao botao-secundario">Cancelar</a>
    </div>
</form>
