<?php

use App\Util\Vista; ?>
<h2><?= Vista::e($titulo) ?></h2>
<p class="subtitulo">Os medicamentos importados ficam disponíveis em todos os lares.</p>

<?php if ($aviso !== ''): ?>
    <div class="mensagem mensagem-erro">&#10007; <?= Vista::e($aviso) ?> Nada foi importado.</div>
<?php endif; ?>

<form class="cartao" action="index.php?p=medicamentos/importar" method="post" enctype="multipart/form-data">
    <div class="campo">
        <label for="ficheiro">Ficheiro CSV *</label>
        <input type="file" id="ficheiro" name="ficheiro" accept=".csv">
        <div class="ajuda">Ficheiro .csv até 2 MB, em UTF-8, com ; como separador e o cabeçalho na primeira linha.</div>
    </div>
    <div class="campo">
        <strong>Colunas do ficheiro</strong><br>
        <code>nome;principio_ativo;marca;dose;via_toma;forma</code>
        <div class="ajuda">Via de toma: oral, injetavel, topica, inalatoria ou outra. Forma: comprimido, capsula, ampola, ml, gota, saqueta, adesivo ou outra.</div>
    </div>
    <div class="acoes">
        <input type="submit" class="botao" value="Importar">
        <a href="medicamentos-exemplo.csv" class="botao botao-secundario" download>Descarregar ficheiro de exemplo</a>
    </div>
</form>

<?php if ($importacao !== null): ?>
    <?php if ($importacao->importadas > 0): ?>
        <div class="mensagem mensagem-ok">&#10003; Importação de <?= Vista::e($importacao->nomeFicheiro) ?> concluída.</div>
    <?php else: ?>
        <div class="mensagem mensagem-aviso">&#9888; Nenhum medicamento de <?= Vista::e($importacao->nomeFicheiro) ?> foi importado.</div>
    <?php endif; ?>

    <div class="resumo">
        <div class="cartao"><div class="texto-2">Linhas lidas</div><div class="numero"><?= $importacao->lidas() ?></div></div>
        <div class="cartao"><div class="texto-2">Importadas</div><div class="numero"><?= $importacao->importadas ?></div></div>
        <div class="cartao"><div class="texto-2">Com erro</div><div class="numero"><?= $importacao->comErro ?></div></div>
        <div class="cartao"><div class="texto-2">Repetidas</div><div class="numero"><?= $importacao->repetidas ?></div></div>
    </div>

    <?php if (count($importacao->recusadas) > 0): ?>
        <h3>Linhas não importadas (<?= count($importacao->recusadas) ?>)</h3>
        <table>
            <tr>
                <th>Linha</th>
                <th>Resultado</th>
                <th>Motivo</th>
            </tr>
            <?php foreach ($importacao->recusadas as $recusada): ?>
                <tr>
                    <td><?= $recusada['linha'] ?></td>
                    <?php if ($recusada['repetida']): ?>
                        <td><span class="estado estado-atraso">&#9888; Repetida</span></td>
                    <?php else: ?>
                        <td><span class="estado estado-nao-administrada">&#10007; Erro</span></td>
                    <?php endif; ?>
                    <td><?= Vista::e($recusada['motivo']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
<?php endif; ?>
