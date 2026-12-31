<?php

use App\Model\Enums\Forma;
use App\Model\Enums\ViaToma;
use App\Util\Vista;

// Um medicamento que já está em terapêuticas não muda de nome, dose, via de toma nem forma.
$bloqueado = $terapeuticas > 0;
?>
<h2><?= Vista::e($titulo) ?></h2>
<p class="subtitulo">Os campos com * são obrigatórios.</p>

<?php if ($aviso !== ''): ?>
    <div class="mensagem mensagem-erro">
        &#10007; <?= Vista::e($aviso) ?>
        <?php if ($idReativar !== null): ?>
            <a href="index.php?p=medicamentos/reativar&amp;id=<?= $idReativar ?>">Reativar este medicamento</a>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php if ($terapeuticas > 0): ?>
    <div class="mensagem mensagem-aviso">&#9888; Este medicamento está em <?= $terapeuticas ?> <?= $terapeuticas === 1 ? 'terapêutica' : 'terapêuticas' ?>. O nome, a dose, a via de toma e a forma não podem ser mudados. Para os mudar, registe um medicamento novo.</div>
<?php endif; ?>

<form class="cartao" action="<?= Vista::e($destino) ?>" method="post">
    <div class="linha-campos">
        <div class="campo">
            <label for="nome">Nome *</label>
            <input type="text" id="nome" name="nome" value="<?= Vista::e($valores['nome'] ?? '') ?>" size="30" maxlength="100" <?= $bloqueado ? 'disabled' : '' ?>>
            <?php if ($bloqueado): ?>
                <div class="ajuda">Bloqueado, porque já está em terapêuticas.</div>
            <?php endif; ?>
            <div class="erro"><?= Vista::e($erros['nome'] ?? '') ?></div>
        </div>
        <div class="campo">
            <label for="principio_ativo">Princípio ativo *</label>
            <input type="text" id="principio_ativo" name="principio_ativo" value="<?= Vista::e($valores['principio_ativo'] ?? '') ?>" size="30" maxlength="150">
            <div class="erro"><?= Vista::e($erros['principio_ativo'] ?? '') ?></div>
        </div>
    </div>
    <div class="linha-campos">
        <div class="campo">
            <label for="marca">Marca *</label>
            <input type="text" id="marca" name="marca" value="<?= Vista::e($valores['marca'] ?? '') ?>" size="30" maxlength="100">
            <div class="erro"><?= Vista::e($erros['marca'] ?? '') ?></div>
        </div>
        <div class="campo">
            <label for="dose">Dose *</label>
            <input type="text" id="dose" name="dose" value="<?= Vista::e($valores['dose'] ?? '') ?>" size="12" maxlength="20" <?= $bloqueado ? 'disabled' : '' ?>>
            <div class="ajuda"><?= $bloqueado ? 'Bloqueada, porque já está em terapêuticas.' : 'Número e unidade: mg, g, mcg, ml, mg/ml ou UI.' ?></div>
            <div class="erro"><?= Vista::e($erros['dose'] ?? '') ?></div>
        </div>
    </div>
    <div class="linha-campos">
        <div class="campo">
            <label for="via_toma">Via de toma *</label>
            <select id="via_toma" name="via_toma" <?= $bloqueado ? 'disabled' : '' ?>>
                <option value="">Escolha a via</option>
                <?php foreach (ViaToma::cases() as $via): ?>
                    <option value="<?= $via->value ?>" <?= ($valores['via_toma'] ?? '') === $via->value ? 'selected' : '' ?>><?= Vista::e($via->texto()) ?></option>
                <?php endforeach; ?>
            </select>
            <div class="erro"><?= Vista::e($erros['via_toma'] ?? '') ?></div>
        </div>
        <div class="campo">
            <label for="forma">Forma *</label>
            <select id="forma" name="forma" <?= $bloqueado ? 'disabled' : '' ?>>
                <option value="">Escolha a forma</option>
                <?php foreach (Forma::cases() as $forma): ?>
                    <option value="<?= $forma->value ?>" <?= ($valores['forma'] ?? '') === $forma->value ? 'selected' : '' ?>><?= Vista::e($forma->texto()) ?></option>
                <?php endforeach; ?>
            </select>
            <div class="ajuda">Unidade em que se conta no stock e nas tomas.</div>
            <div class="erro"><?= Vista::e($erros['forma'] ?? '') ?></div>
        </div>
    </div>

    <div class="acoes">
        <input type="submit" class="botao" value="Guardar medicamento">
        <a href="index.php?p=medicamentos" class="botao botao-secundario">Cancelar</a>
    </div>
</form>
