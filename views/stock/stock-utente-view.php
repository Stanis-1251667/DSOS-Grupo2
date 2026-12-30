<?php

use App\Util\Formato;
use App\Util\Vista;

$textosEstado = ['ok' => '✔ Em stock', 'baixo' => '⚠ Stock baixo', 'esgotado' => '✖ Esgotado'];
$textosTipo = ['ENTRADA' => 'Entrada', 'SAIDA' => 'Saída', 'ACERTO' => 'Acerto'];
?>
<h2><?= $nomeUtente === '' ? 'Stock do utente' : 'Stock de ' . Vista::e($nomeUtente) ?></h2>

<?php if ($erro !== ''): ?>
    <div class="mensagem mensagem-erro">✖ <?= Vista::e($erro) ?></div>
<?php endif; ?>

<form class="cartao" method="get" action="index.php">
    <input type="hidden" name="p" value="stock/utente">
    <div class="filtros">
        <div>
            <label for="utente">Utente</label>
            <select id="utente" name="utente" required>
                <option value="">Escolha o utente</option>
                <?php foreach ($utentes as $id => $nome): ?>
                    <option value="<?= $id ?>" <?= $id === $idUtente ? 'selected' : '' ?>><?= Vista::e($nome) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>&nbsp;</label>
            <button type="submit" class="botao">Ver stock</button>
        </div>
    </div>
</form>

<?php if ($nomeUtente !== ''): ?>
    <section class="cartao">
        <h3>Medicamentos</h3>
        <?php if ($stocks === []): ?>
            <p>Este utente ainda não tem stock.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Medicamento</th>
                    <th class="coluna-numero">Quantidade</th>
                    <th class="coluna-numero">Mínimo</th>
                    <th>Estado</th>
                </tr>
                <?php foreach ($stocks as $stock): ?>
                    <tr>
                        <td><?= Vista::e($stock->nomeMedicamento . ' ' . $stock->dose) ?></td>
                        <td class="coluna-numero"><?= Formato::quantidade($stock->quantidade) ?></td>
                        <td class="coluna-numero"><?= Formato::quantidade($stock->quantidadeMinima) ?></td>
                        <td><span class="estado estado-<?= $stock->estado() ?>"><?= $textosEstado[$stock->estado()] ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </section>

    <section class="cartao">
        <h3>Últimos movimentos</h3>
        <?php if ($movimentos === []): ?>
            <p>Ainda não há movimentos.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Data</th>
                    <th>Medicamento</th>
                    <th>Tipo</th>
                    <th class="coluna-numero">Quantidade</th>
                    <th>Técnico</th>
                    <th>Motivo</th>
                </tr>
                <?php foreach ($movimentos as $movimento): ?>
                    <tr>
                        <td><?= Formato::dataHora($movimento->dataHora) ?></td>
                        <td><?= Vista::e($movimento->nomeMedicamento . ' ' . $movimento->dose) ?></td>
                        <td><?= $textosTipo[$movimento->tipo] ?></td>
                        <td class="coluna-numero"><?= $movimento->variacao() > 0 ? '+' : '' ?><?= Formato::quantidade($movimento->variacao()) ?></td>
                        <td><?= Vista::e($movimento->nomeTecnico) ?></td>
                        <td><?= Vista::e($movimento->motivo) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </section>
<?php endif; ?>
