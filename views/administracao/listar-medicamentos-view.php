<?php

use App\Model\Enums\Forma;
use App\Model\Enums\ViaToma;
use App\Util\Vista;

$estados = ['ativos' => 'Ativos', 'desativados' => 'Desativados', 'todos' => 'Todos'];
?>
<h2>Medicamentos</h2>
<p class="subtitulo">Comuns a todos os lares · <?= count($medicamentos) ?> <?= count($medicamentos) === 1 ? 'medicamento' : 'medicamentos' ?></p>

<?php if ($mensagem !== ''): ?>
    <div class="mensagem mensagem-ok">&#10003; <?= Vista::e($mensagem) ?></div>
<?php endif; ?>

<form class="cartao filtros" action="index.php" method="get">
    <input type="hidden" name="p" value="medicamentos">
    <div>
        <label for="pesquisa">Nome ou princípio ativo</label>
        <input type="text" id="pesquisa" name="pesquisa" value="<?= Vista::e($filtros['pesquisa'] ?? '') ?>" size="24">
    </div>
    <div>
        <label for="via">Via de toma</label>
        <select id="via" name="via">
            <option value="">Todas</option>
            <?php foreach (ViaToma::cases() as $via): ?>
                <option value="<?= $via->value ?>" <?= ($filtros['via'] ?? '') === $via->value ? 'selected' : '' ?>><?= Vista::e($via->texto()) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="forma">Forma</label>
        <select id="forma" name="forma">
            <option value="">Todas</option>
            <?php foreach (Forma::cases() as $forma): ?>
                <option value="<?= $forma->value ?>" <?= ($filtros['forma'] ?? '') === $forma->value ? 'selected' : '' ?>><?= Vista::e($forma->texto()) ?></option>
            <?php endforeach; ?>
        </select>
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
    <p>
        <a href="index.php?p=medicamentos/novo" class="botao">Novo medicamento</a>
        <a href="index.php?p=medicamentos/importar" class="botao botao-secundario">Importar CSV</a>
        <a href="index.php?p=medicamentos/importacoes" class="botao botao-secundario">Histórico de importações</a>
    </p>
<?php endif; ?>

<?php if (count($medicamentos) === 0): ?>
    <p>Nenhum medicamento encontrado.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Nome e princípio ativo</th>
            <th>Marca</th>
            <th>Dose</th>
            <th>Via de toma e forma</th>
            <th>Estado</th>
            <?php if ($podeGerir): ?><th></th><?php endif; ?>
        </tr>
        <?php foreach ($medicamentos as $medicamento): ?>
            <tr>
                <td>
                    <?= Vista::e($medicamento->nome) ?>
                    <div class="texto-2"><?= Vista::e($medicamento->principioAtivo) ?></div>
                </td>
                <td><?= Vista::e($medicamento->marca) ?></td>
                <td><?= Vista::e($medicamento->dose) ?></td>
                <td>
                    <?= Vista::e($medicamento->viaToma->texto()) ?>
                    <div class="texto-2"><?= Vista::e($medicamento->forma->texto()) ?></div>
                </td>
                <?php if ($medicamento->ativo): ?>
                    <td><span class="estado estado-administrada">&#10003; Ativo</span></td>
                <?php else: ?>
                    <td><span class="estado estado-pendente">&#8211; Desativado</span></td>
                <?php endif; ?>
                <?php if ($podeGerir): ?>
                    <td>
                        <?php if ($medicamento->ativo): ?>
                            <a href="index.php?p=medicamentos/editar&amp;id=<?= $medicamento->idMedicamento ?>" class="botao botao-pequeno botao-secundario">Editar</a>
                            <a href="index.php?p=medicamentos/desativar&amp;id=<?= $medicamento->idMedicamento ?>" class="botao botao-pequeno botao-secundario">Desativar</a>
                        <?php else: ?>
                            <a href="index.php?p=medicamentos/reativar&amp;id=<?= $medicamento->idMedicamento ?>" class="botao botao-pequeno">Reativar</a>
                        <?php endif; ?>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
