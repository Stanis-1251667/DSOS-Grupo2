<?php

use App\Util\Vista; ?>
<h2>Utentes</h2>
<p class="subtitulo"><?= count($utentes) ?> <?= count($utentes) === 1 ? 'utente ativo' : 'utentes ativos' ?></p>

<?php if ($mensagem !== ''): ?>
    <div class="mensagem mensagem-ok">&#10003; <?= Vista::e($mensagem) ?></div>
<?php endif; ?>

<p><a href="index.php?p=utentes/novo" class="botao">Novo utente</a></p>

<?php if (count($utentes) === 0): ?>
    <p>Ainda não há utentes registados.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Nome</th>
            <th>Número de utente</th>
            <?php if ($mostrarLar): ?><th>Lar</th><?php endif; ?>
            <th>Quarto</th>
            <th>Idade</th>
            <th>Data de entrada</th>
            <th></th>
        </tr>
        <?php foreach ($utentes as $utente): ?>
            <tr>
                <td><?= Vista::e($utente->nome) ?></td>
                <td><?= Vista::e($utente->numeroUtente) ?></td>
                <?php if ($mostrarLar): ?><td><?= Vista::e($utente->nomeLar) ?></td><?php endif; ?>
                <td><?= Vista::e($utente->quarto ?? '–') ?></td>
                <td><?= $utente->idade() ?></td>
                <td><?= Vista::e(date('d/m/Y', strtotime($utente->dataEntrada))) ?></td>
                <td><a href="index.php?p=utentes/editar&amp;id=<?= $utente->idUtente ?>" class="botao botao-pequeno botao-secundario">Editar</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
