<?php

use App\Util\Vista;

$ficha = 'index.php?p=utentes/ficha&id=' . $utente->idUtente;
?>
<h2><?= Vista::e($titulo) ?></h2>
<p class="subtitulo"><?= Vista::e($utente->nome) ?> · <?= Vista::e($utente->nomeLar) ?></p>

<?php if ($aviso !== ''): ?>
    <div class="mensagem mensagem-erro">&#10007; <?= Vista::e($aviso) ?></div>
    <p><a href="<?= Vista::e($ficha) ?>" class="botao botao-secundario">Voltar à ficha</a></p>
<?php else: ?>
    <form class="cartao" action="<?= Vista::e($destino) ?>" method="post">
        <?php if ($reativar): ?>
            <p>Depois de reativado, volta a aparecer na lista de utentes e pode ter terapêuticas novas.</p>
        <?php else: ?>
            <p>Depois de desativado, deixa de aparecer na lista de utentes ativos. O histórico mantém-se e pode ser reativado.</p>
        <?php endif; ?>

        <div class="acoes">
            <input type="submit" class="botao" value="<?= $reativar ? 'Reativar' : 'Desativar' ?>">
            <a href="<?= Vista::e($ficha) ?>" class="botao botao-secundario">Cancelar</a>
        </div>
    </form>
<?php endif; ?>
