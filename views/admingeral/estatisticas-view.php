<?php

use App\Util\Vista;

$numero = fn(int $valor) => number_format($valor, 0, ',', ' ');
// Largura da barra em percentagem: a linha com o maior total enche-a toda.
$largura = fn(int $valor, array $totais) => max($totais) === 0 ? 0 : round(100 * $valor / max($totais));
?>
<h2>Estatísticas</h2>
<?php if ($estatisticas !== null): ?>
    <p class="subtitulo">
        Tomas de <?= date('d/m/Y', strtotime($estatisticas->de)) ?> a <?= date('d/m/Y', strtotime($estatisticas->ate)) ?> ·
        <?= $estatisticas->lar === null ? 'todos os lares' : Vista::e($estatisticas->lar->nome) ?>
    </p>
<?php endif; ?>

<?php if ($aviso !== ''): ?>
    <div class="mensagem mensagem-erro">&#10007; <?= Vista::e($aviso) ?></div>
<?php endif; ?>

<form class="cartao filtros" action="index.php" method="get">
    <input type="hidden" name="p" value="estatisticas">
    <div>
        <label for="lar">Lar</label>
        <select id="lar" name="lar">
            <option value="">Todos os lares</option>
            <?php foreach ($lares as $lar): ?>
                <option value="<?= $lar->idLar ?>" <?= ($filtros['lar'] ?? '') === (string) $lar->idLar ? 'selected' : '' ?>><?= Vista::e($lar->nome) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="de">De</label>
        <input type="date" id="de" name="de" value="<?= Vista::e($filtros['de'] ?? '') ?>">
    </div>
    <div>
        <label for="ate">Até</label>
        <input type="date" id="ate" name="ate" value="<?= Vista::e($filtros['ate'] ?? '') ?>">
    </div>
    <div>
        <label>&nbsp;</label>
        <input type="submit" class="botao botao-secundario" value="Aplicar">
        <a href="index.php?p=estatisticas" class="botao botao-secundario">Limpar</a>
    </div>
</form>

<?php if ($estatisticas !== null): ?>
    <div class="quadros">
        <div class="cartao">
            <h3>Utentes ativos por lar</h3>
            <p class="texto-2">Número atual, não depende das datas.</p>
            <?php if ($estatisticas->utentesPorLar === []): ?>
                <p>Ainda não há lares.</p>
            <?php else: ?>
                <?php $totais = array_column($estatisticas->utentesPorLar, 'totalUtentes'); ?>
                <table>
                    <tr><th>Lar</th><th></th><th class="coluna-numero">Utentes</th></tr>
                    <?php foreach ($estatisticas->utentesPorLar as $lar): ?>
                        <tr>
                            <td><?= Vista::e($lar->nome) ?><?= $lar->ativo ? '' : ' <span class="texto-2">(desativado)</span>' ?></td>
                            <td class="grafico"><div class="barra" style="width: <?= $largura($lar->totalUtentes, $totais) ?>%"></div></td>
                            <td class="coluna-numero"><?= $numero($lar->totalUtentes) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>

        <div class="cartao">
            <h3>Tomas não administradas por lar</h3>
            <p class="texto-2">Das tomas com horário já registadas. Não conta as SOS.</p>
            <?php if ($estatisticas->tomasPorLar === []): ?>
                <p>Ainda não há lares.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>Lar</th>
                        <th class="coluna-numero">Registadas</th>
                        <th class="coluna-numero">Não administradas</th>
                        <th class="coluna-numero">%</th>
                    </tr>
                    <?php foreach ($estatisticas->tomasPorLar as $tomas): ?>
                        <tr>
                            <td><?= Vista::e($tomas->nomeLar) ?><?= $tomas->larAtivo ? '' : ' <span class="texto-2">(desativado)</span>' ?></td>
                            <td class="coluna-numero"><?= $numero($tomas->registadas) ?></td>
                            <td class="coluna-numero"><?= $numero($tomas->naoAdministradas) ?></td>
                            <td class="coluna-numero"><?= $tomas->percentagem() === null ? '–' : number_format($tomas->percentagem(), 1, ',', '') . '%' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>

        <div class="cartao">
            <h3>Utentes com mais tomas SOS</h3>
            <p class="texto-2">Os 10 com mais tomas SOS administradas.</p>
            <?php if ($estatisticas->utentesComMaisSos === []): ?>
                <p>Sem dados neste período.</p>
            <?php else: ?>
                <?php $totais = array_column($estatisticas->utentesComMaisSos, 'total'); ?>
                <table>
                    <tr><th>Utente</th><th></th><th class="coluna-numero">Tomas</th></tr>
                    <?php foreach ($estatisticas->utentesComMaisSos as $linha): ?>
                        <tr>
                            <td><?= Vista::e($linha->nome) ?><br><span class="texto-2"><?= Vista::e($linha->detalhe) ?></span></td>
                            <td class="grafico"><div class="barra barra-sos" style="width: <?= $largura($linha->total, $totais) ?>%"></div></td>
                            <td class="coluna-numero"><?= $numero($linha->total) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>

        <div class="cartao">
            <h3>Medicamentos mais usados</h3>
            <p class="texto-2">Os 10 com mais tomas administradas, incluindo SOS.</p>
            <?php if ($estatisticas->medicamentosMaisUsados === []): ?>
                <p>Sem dados neste período.</p>
            <?php else: ?>
                <?php $totais = array_column($estatisticas->medicamentosMaisUsados, 'total'); ?>
                <table>
                    <tr><th>Medicamento</th><th></th><th class="coluna-numero">Tomas</th></tr>
                    <?php foreach ($estatisticas->medicamentosMaisUsados as $linha): ?>
                        <tr>
                            <td><?= Vista::e($linha->nome) ?><br><span class="texto-2"><?= Vista::e($linha->detalhe) ?></span></td>
                            <td class="grafico"><div class="barra" style="width: <?= $largura($linha->total, $totais) ?>%"></div></td>
                            <td class="coluna-numero"><?= $numero($linha->total) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
