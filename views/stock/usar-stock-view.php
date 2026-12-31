<?php

use App\Util\Formato;
use App\Util\Vista;

$textosEstado = ['ok' => '✔ Em stock', 'baixo' => '⚠ Stock baixo', 'esgotado' => '✖ Esgotado'];
?>
<h2>Usar stock de outro utente</h2>

<?php if ($erro !== ''): ?>
    <div class="mensagem mensagem-erro">✖ <?= Vista::e($erro) ?></div>
<?php endif; ?>

<?php if ($toma === null): ?>
    <a href="index.php?p=stock/utente" class="botao botao-secundario">Voltar aos stocks</a>
<?php else: ?>
    <div class="mensagem mensagem-aviso">
        ⚠ <strong><?= Vista::e($toma->nomeUtente) ?></strong> não tem stock suficiente de <?= Vista::e($toma->nomeMedicamento . ' ' . $toma->dose) ?>
        para a toma<?= $toma->sos ? ' SOS' : '' ?> de <?= Formato::dataHora($toma->dataHoraPrevista) ?>. Precisa de <?= Formato::quantidade($toma->quantidade) ?>.
    </div>

    <section class="cartao">
        <h3>Quem pode ceder</h3>
        <?php if ($stocks === []): ?>
            <p>Nenhum utente do lar tem este medicamento em quantidade suficiente. A toma fica como estava.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Utente</th>
                    <th class="coluna-numero">Quantidade</th>
                    <th class="coluna-numero">Mínimo</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
                <?php foreach ($stocks as $stock): ?>
                    <tr <?= $stock === $escolhido ? 'class="escolhida"' : '' ?>>
                        <td><?= Vista::e($stock->nomeUtente) ?></td>
                        <td class="coluna-numero"><?= Formato::quantidade($stock->quantidade) ?></td>
                        <td class="coluna-numero"><?= Formato::quantidade($stock->quantidadeMinima) ?></td>
                        <td><span class="estado estado-<?= $stock->estado() ?>"><?= $textosEstado[$stock->estado()] ?></span></td>
                        <td>
                            <?php if ($stock === $escolhido): ?>
                                Escolhido
                            <?php else: ?>
                                <a href="index.php?<?= Vista::e(http_build_query(['p' => 'stock/usar'] + $campos + ['cede' => $stock->idStock])) ?>" class="botao botao-pequeno botao-secundario">Escolher</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </section>

    <?php if ($escolhido !== null): ?>
        <section class="cartao">
            <h3>Confirmar uso do stock de outro utente</h3>
            <p>
                <strong>Quem toma:</strong> <?= Vista::e($toma->nomeUtente) ?><br>
                <strong>Quem cede:</strong> <?= Vista::e($escolhido->nomeUtente) ?> · fica com <?= Formato::quantidade($escolhido->quantidade - $toma->quantidade) ?><br>
                <strong>Quantidade:</strong> <?= Formato::quantidade($toma->quantidade) ?> de <?= Vista::e($toma->nomeMedicamento . ' ' . $toma->dose) ?>
            </p>
            <p>A toma fica validada e a despesa passa para <?= Vista::e($toma->nomeUtente) ?>.</p>
            <form method="post" action="index.php?p=stock/usar/confirmar">
                <?php foreach ($campos as $nome => $valor): ?>
                    <input type="hidden" name="<?= $nome ?>" value="<?= Vista::e((string) $valor) ?>">
                <?php endforeach; ?>
                <input type="hidden" name="cede" value="<?= $escolhido->idStock ?>">
                <button type="submit" class="botao">Confirmar e validar toma</button>
                <a href="index.php?p=stock/utente&amp;utente=<?= $toma->idUtente ?>" class="botao botao-secundario">Cancelar</a>
            </form>
        </section>
    <?php endif; ?>
<?php endif; ?>
