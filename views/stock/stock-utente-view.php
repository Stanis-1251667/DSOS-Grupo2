<?php

use App\Util\Formato;
use App\Util\Vista;

$textosEstado = ['ok' => '✔ Em stock', 'baixo' => '⚠ Stock baixo', 'esgotado' => '✖ Esgotado'];
$textosTipo = ['ENTRADA' => 'Entrada', 'SAIDA' => 'Saída', 'ACERTO' => 'Acerto'];
?>
<h2><?= $nomeUtente === '' ? 'Stock do utente' : 'Stock de ' . Vista::e($nomeUtente) ?></h2>
<?php if ($despesa !== null): ?>
    <p class="subtitulo">Despesa de <?= Formato::mes($mes) ?>: <strong><?= Formato::euros($despesa->total()) ?></strong></p>
<?php endif; ?>

<?php if ($mensagem !== ''): ?>
    <div class="mensagem mensagem-ok">✔ <?= Vista::e($mensagem) ?></div>
<?php endif; ?>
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
                        <td class="coluna-numero">
                            <form method="post" action="index.php?p=stock/utente/minimo">
                                <input type="hidden" name="utente" value="<?= $idUtente ?>">
                                <input type="hidden" name="stock" value="<?= $stock->idStock ?>">
                                <input class="campo-curto" name="minimo" type="number" min="0" max="99999" step="0.01" required aria-label="Mínimo de <?= Vista::e($stock->nomeMedicamento) ?>" value="<?= $stock->quantidadeMinima ?>">
                                <button type="submit" class="botao botao-pequeno botao-secundario">Guardar</button>
                            </form>
                        </td>
                        <td><span class="estado estado-<?= $stock->estado() ?>"><?= $textosEstado[$stock->estado()] ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </section>

    <section class="cartao">
        <h3>Registar entrada</h3>
        <form method="post" action="index.php?p=stock/utente/entrada">
            <input type="hidden" name="utente" value="<?= $idUtente ?>">
            <div class="filtros">
                <div>
                    <label for="medicamento">Medicamento</label>
                    <select id="medicamento" name="medicamento" required>
                        <option value="">Escolha o medicamento</option>
                        <?php foreach ($medicamentos as $id => $nome): ?>
                            <option value="<?= $id ?>" <?= (string) $id === ($valores['medicamento'] ?? '') ? 'selected' : '' ?>><?= Vista::e($nome) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="quantidade">Quantidade</label>
                    <input id="quantidade" name="quantidade" type="number" min="0.01" max="99999" step="0.01" required value="<?= Vista::e($valores['quantidade'] ?? '') ?>">
                </div>
                <div>
                    <label for="preco">Preço unitário (€)</label>
                    <input id="preco" name="preco" type="number" min="0" max="99999" step="0.0001" required value="<?= Vista::e($valores['preco'] ?? '') ?>">
                </div>
                <div>
                    <label>&nbsp;</label>
                    <button type="submit" class="botao">Registar entrada</button>
                </div>
            </div>
        </form>
    </section>

    <?php if ($stocks !== []): ?>
        <section class="cartao">
            <h3>Acertar stock</h3>
            <form method="post" action="index.php?p=stock/utente/acerto">
                <input type="hidden" name="utente" value="<?= $idUtente ?>">
                <div class="filtros">
                    <div>
                        <label for="stock">Medicamento</label>
                        <select id="stock" name="stock" required>
                            <option value="">Escolha o medicamento</option>
                            <?php foreach ($stocks as $stock): ?>
                                <option value="<?= $stock->idStock ?>" <?= (string) $stock->idStock === ($valores['stock'] ?? '') ? 'selected' : '' ?>><?= Vista::e($stock->nomeMedicamento . ' ' . $stock->dose) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="contada">Quantidade contada</label>
                        <input id="contada" name="contada" type="number" min="0" max="99999" step="0.01" required value="<?= Vista::e($valores['contada'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="motivo">Motivo</label>
                        <input id="motivo" name="motivo" type="text" maxlength="200" required value="<?= Vista::e($valores['motivo'] ?? '') ?>">
                    </div>
                    <div>
                        <label>&nbsp;</label>
                        <button type="submit" class="botao">Acertar stock</button>
                    </div>
                </div>
            </form>
        </section>
    <?php endif; ?>

    <section class="cartao" id="despesa">
        <h3>Despesa mensal</h3>
        <form method="get" action="index.php#despesa">
            <input type="hidden" name="p" value="stock/utente">
            <input type="hidden" name="utente" value="<?= $idUtente ?>">
            <div class="filtros">
                <div>
                    <label for="mes">Mês</label>
                    <select id="mes" name="mes">
                        <?php foreach ($meses as $opcao): ?>
                            <option value="<?= $opcao ?>" <?= $opcao === $mes ? 'selected' : '' ?>><?= Formato::mes($opcao) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>&nbsp;</label>
                    <button type="submit" class="botao">Ver despesa</button>
                </div>
            </div>
        </form>
        <table>
            <tr>
                <th>Origem</th>
                <th class="coluna-numero">Valor</th>
            </tr>
            <tr>
                <td>Entradas no stock</td>
                <td class="coluna-numero"><?= Formato::euros($despesa->entradas) ?></td>
            </tr>
            <tr>
                <td>Usado do stock de outros utentes</td>
                <td class="coluna-numero">+ <?= Formato::euros($despesa->usado) ?></td>
            </tr>
            <tr>
                <td>Cedido a outros utentes</td>
                <td class="coluna-numero">− <?= Formato::euros($despesa->cedido) ?></td>
            </tr>
            <tr>
                <td><strong>Total</strong></td>
                <td class="coluna-numero"><strong><?= Formato::euros($despesa->total()) ?></strong></td>
            </tr>
        </table>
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
