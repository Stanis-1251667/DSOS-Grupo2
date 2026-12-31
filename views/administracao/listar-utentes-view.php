<?php

use App\Util\Vista;

$estados = ['ativos' => 'Ativos', 'desativados' => 'Desativados', 'todos' => 'Todos'];
$pesquisou = ($filtros['pesquisa'] ?? '') !== '' || ($filtros['estado'] ?? '') !== '';
?>
<h2>Utentes</h2>
<p class="subtitulo"><?= count($utentes) ?> <?= count($utentes) === 1 ? 'utente' : 'utentes' ?></p>

<form class="cartao filtros" action="index.php" method="get">
    <input type="hidden" name="p" value="utentes">
    <div>
        <label for="pesquisa">Nome ou número de utente</label>
        <input type="text" id="pesquisa" name="pesquisa" value="<?= Vista::e($filtros['pesquisa'] ?? '') ?>" size="30">
    </div>
    <div>
        <label for="estado">Estado</label>
        <select id="estado" name="estado">
            <?php foreach ($estados as $valor => $texto): ?>
                <option value="<?= $valor ?>" <?= ($filtros['estado'] ?? '') === $valor ? 'selected' : '' ?>><?= $texto ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label>&nbsp;</label>
        <input type="submit" class="botao botao-secundario" value="Pesquisar">
    </div>
</form>

<?php if ($podeGerir): ?>
    <p><a href="index.php?p=utentes/novo" class="botao">Novo utente</a></p>
<?php endif; ?>

<?php if (count($utentes) === 0): ?>
    <p><?= $pesquisou ? 'Nenhum utente encontrado.' : 'Ainda não há utentes registados.' ?></p>
<?php else: ?>
    <table>
        <tr>
            <th><?= $mostrarLar ? 'Nome e lar' : 'Nome' ?></th>
            <th>Número de utente</th>
            <th>Quarto</th>
            <th>Idade</th>
            <th>Data de entrada</th>
            <th>Estado</th>
            <th></th>
        </tr>
        <?php foreach ($utentes as $utente): ?>
            <tr>
                <td>
                    <?= Vista::e($utente->nome) ?>
                    <?php if ($mostrarLar): ?><div class="texto-2"><?= Vista::e($utente->nomeLar) ?></div><?php endif; ?>
                </td>
                <td><?= Vista::e($utente->numeroUtente) ?></td>
                <td><?= Vista::e($utente->quarto ?? '–') ?></td>
                <td><?= $utente->idade() ?></td>
                <td><?= Vista::e(date('d/m/Y', strtotime($utente->dataEntrada))) ?></td>
                <?php if ($utente->ativo): ?>
                    <td><span class="estado estado-administrada">&#10003; Ativo</span></td>
                <?php else: ?>
                    <td><span class="estado estado-pendente">&#8211; Desativado</span></td>
                <?php endif; ?>
                <td>
                    <a href="index.php?p=utentes/ficha&amp;id=<?= $utente->idUtente ?>" class="botao botao-pequeno botao-secundario">Ver ficha</a>
                    <?php if ($podeGerir && $utente->ativo): ?>
                        <a href="index.php?p=utentes/editar&amp;id=<?= $utente->idUtente ?>" class="botao botao-pequeno botao-secundario">Editar</a>
                        <a href="index.php?p=utentes/desativar&amp;id=<?= $utente->idUtente ?>" class="botao botao-pequeno botao-secundario">Desativar</a>
                    <?php elseif ($podeGerir): ?>
                        <a href="index.php?p=utentes/reativar&amp;id=<?= $utente->idUtente ?>" class="botao botao-pequeno">Reativar</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
