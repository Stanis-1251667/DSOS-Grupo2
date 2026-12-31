<?php

use App\Util\Vista; ?>
<h2>Medicamentos</h2>
<p class="subtitulo">Comuns a todos os lares · <?= count($medicamentos) ?> <?= count($medicamentos) === 1 ? 'ativo' : 'ativos' ?></p>

<?php if ($mensagem !== ''): ?>
    <div class="mensagem mensagem-ok">&#10003; <?= Vista::e($mensagem) ?></div>
<?php endif; ?>

<?php if ($podeGerir): ?>
    <p><a href="index.php?p=medicamentos/novo" class="botao">Novo medicamento</a></p>
<?php endif; ?>

<?php if (count($medicamentos) === 0): ?>
    <p>Ainda não há medicamentos registados.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Nome</th>
            <th>Princípio ativo</th>
            <th>Marca</th>
            <th>Dose</th>
            <th>Via de toma</th>
            <th>Forma</th>
            <?php if ($podeGerir): ?><th></th><?php endif; ?>
        </tr>
        <?php foreach ($medicamentos as $medicamento): ?>
            <tr>
                <td><?= Vista::e($medicamento->nome) ?></td>
                <td><?= Vista::e($medicamento->principioAtivo) ?></td>
                <td><?= Vista::e($medicamento->marca) ?></td>
                <td><?= Vista::e($medicamento->dose) ?></td>
                <td><?= Vista::e($medicamento->viaToma->texto()) ?></td>
                <td><?= Vista::e($medicamento->forma->texto()) ?></td>
                <?php if ($podeGerir): ?>
                    <td><a href="index.php?p=medicamentos/editar&amp;id=<?= $medicamento->idMedicamento ?>" class="botao botao-pequeno botao-secundario">Editar</a></td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
