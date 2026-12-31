<?php

use App\Util\Formato;
use App\Util\Vista;

$textosEstado = ['baixo' => '⚠ Stock baixo', 'esgotado' => '✖ Esgotado'];
?>
<h2>A encomendar</h2>
<p class="subtitulo">Medicamentos com quantidade igual ou inferior à mínima</p>

<?php if ($mensagem !== ''): ?>
    <div class="mensagem mensagem-ok">✔ <?= Vista::e($mensagem) ?></div>
<?php endif; ?>
<?php if ($erro !== ''): ?>
    <div class="mensagem mensagem-erro">✖ <?= Vista::e($erro) ?></div>
<?php endif; ?>

<section class="cartao">
    <?php if ($stocks === []): ?>
        <p>Não há medicamentos a encomendar.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Medicamento</th>
                <th>Utente</th>
                <th class="coluna-numero">Quantidade</th>
                <th class="coluna-numero">Mínimo</th>
                <th>Encomenda</th>
            </tr>
            <?php foreach ($stocks as $stock): ?>
                <tr>
                    <td>
                        <?= Vista::e($stock->nomeMedicamento . ' ' . $stock->dose) ?><br>
                        <span class="estado estado-<?= $stock->estado() ?>"><?= $textosEstado[$stock->estado()] ?></span>
                        <?php if ($stock->sos): ?><span class="estado estado-sos">✚ SOS</span><?php endif; ?>
                    </td>
                    <td><a href="index.php?p=stock/utente&amp;utente=<?= $stock->idUtente ?>"><?= Vista::e($stock->nomeUtente) ?></a></td>
                    <td class="coluna-numero"><?= Formato::quantidade($stock->quantidade) ?></td>
                    <td class="coluna-numero"><?= Formato::quantidade($stock->quantidadeMinima) ?></td>
                    <td>
                        <?php if ($stock->dataEncomenda === null): ?>
                            <form method="post" action="index.php?p=stock/encomendar/marcar">
                                <input type="hidden" name="stock" value="<?= $stock->idStock ?>">
                                <button type="submit" class="botao botao-pequeno">Marcar encomendado</button>
                            </form>
                        <?php else: ?>
                            Encomendado a <?= Formato::dataHora($stock->dataEncomenda) ?>
                            <form method="post" action="index.php?p=stock/encomendar/anular">
                                <input type="hidden" name="stock" value="<?= $stock->idStock ?>">
                                <button type="submit" class="botao botao-pequeno botao-secundario">Anular</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</section>
