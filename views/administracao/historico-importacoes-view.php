<?php

use App\Util\Vista; ?>
<h2><?= Vista::e($titulo) ?></h2>
<p class="subtitulo">Medicamentos importados por CSV, da importação mais recente para a mais antiga.</p>

<p>
    <a href="index.php?p=medicamentos/importar" class="botao">Importar CSV</a>
    <a href="index.php?p=medicamentos" class="botao botao-secundario">Voltar aos medicamentos</a>
</p>

<?php if (count($importacoes) === 0): ?>
    <p>Ainda não foram feitas importações.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Data e hora</th>
            <th>Quem importou</th>
            <th>Ficheiro</th>
            <th>Linhas importadas</th>
            <th>Linhas com erro ou repetidas</th>
        </tr>
        <?php foreach ($importacoes as $importacao): ?>
            <tr>
                <td><?= Vista::e(date('d/m/Y H:i', strtotime($importacao->dataHora))) ?></td>
                <td><?= Vista::e($importacao->nomeUtilizador) ?></td>
                <td><?= Vista::e($importacao->nomeFicheiro) ?></td>
                <td><?= $importacao->importadas ?></td>
                <td><?= $importacao->naoImportadas() ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
