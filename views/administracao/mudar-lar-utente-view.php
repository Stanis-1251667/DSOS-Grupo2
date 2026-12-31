<?php

use App\Util\Vista; ?>
<h2><?= Vista::e($titulo) ?></h2>
<p class="subtitulo"><?= Vista::e($utente->nome) ?> · Lar atual: <?= Vista::e($utente->nomeLar) ?></p>

<?php if ($aviso !== ''): ?>
    <div class="mensagem mensagem-erro">&#10007; <?= Vista::e($aviso) ?></div>
<?php endif; ?>

<form class="cartao" action="index.php?p=utentes/mudar-lar&amp;id=<?= $utente->idUtente ?>" method="post">
    <?php if (!$utente->ativo): ?>
        <p>Este utente está desativado, por isso não pode mudar de lar.</p>
    <?php elseif (count($lares) === 0): ?>
        <p>Não há outro lar para onde mudar o utente.</p>
    <?php else: ?>
        <div class="campo">
            <label for="id_lar">Lar novo *</label>
            <select id="id_lar" name="id_lar">
                <option value="">Escolha o lar</option>
                <?php foreach ($lares as $idLar => $nomeLar): ?>
                    <option value="<?= $idLar ?>"><?= Vista::e($nomeLar) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <p>O utente mantém o número, as terapêuticas, as tomas e o stock. O quarto também não muda: se for outro, corrija-o depois na ficha, em "Editar".</p>
    <?php endif; ?>

    <div class="acoes">
        <?php if ($utente->ativo && count($lares) > 0): ?>
            <input type="submit" class="botao" value="Mudar de lar">
        <?php endif; ?>
        <a href="index.php?p=utentes/ficha&amp;id=<?= $utente->idUtente ?>" class="botao botao-secundario">Cancelar</a>
    </div>
</form>
