<?php

use App\Model\Enums\EstadoToma;
use App\Util\Vista;

$diasSemana = [1 => 'Segunda-feira', 'Terça-feira', 'Quarta-feira', 'Quinta-feira', 'Sexta-feira', 'Sábado', 'Domingo'];
$estados = [
    '' => 'Todos',
    'pendente' => 'Pendente',
    'atraso' => 'Em atraso',
    'administrada' => 'Administrada',
    'nao-administrada' => 'Não administrada',
    'validada' => 'Validada',
    'sos' => 'SOS',
];
$momento = strtotime($dia);
$hoje = $dia === date('Y-m-d');
$linkDia = fn(string $mudanca) => 'index.php?' . http_build_query([
    'p' => 'plano',
    'dia' => date('Y-m-d', strtotime("$dia $mudanca")),
    'utente' => $idUtente,
    'estado' => $estado,
]);
$linkToma = fn($toma, string $acao) => 'index.php?' . http_build_query([
    'p' => "plano/$acao",
    'terapeutica' => $toma->idTerapeutica,
    'prevista' => $toma->dataHoraPrevista,
    'utente' => $idUtente,
    'estado' => $estado,
]);
$linkValidar = fn($toma) => 'index.php?' . http_build_query([
    'p' => 'plano/validar',
    'toma' => $toma->idToma,
    'utente' => $idUtente,
    'estado' => $estado,
]);
// Página dos stocks onde se escolhe quem cede (US63).
$linkStock = fn($toma) => 'index.php?' . http_build_query(['p' => 'stock/usar'] + ($toma->pendente()
    ? ['terapeutica' => $toma->idTerapeutica, 'prevista' => $toma->dataHoraPrevista]
    : ['toma' => $toma->idToma]));
$mensagens = [
    'administrada' => 'Toma registada como administrada.',
    'nao-administrada' => 'Toma registada como não administrada.',
    'validada' => 'Toma validada.',
    'sos' => 'Toma SOS registada. Falta validá-la.',
];
?>
<h2><?= Vista::e($titulo) ?></h2>
<p class="subtitulo"><?= $diasSemana[(int) date('N', $momento)] . ', ' . date('d/m/Y', $momento) . ($hoje ? ' · hoje, ' . date('H:i') : '') ?></p>

<?php if (isset($mensagens[$feito])): ?>
    <div class="mensagem mensagem-ok">✔ <?= $mensagens[$feito] ?></div>
<?php endif; ?>

<div class="resumo resumo-plano">
    <?php foreach ($resumo as $nome => $total): ?>
        <div class="cartao">
            <div class="numero"><?= $total ?></div><?= $nome ?>
        </div>
    <?php endforeach; ?>
</div>

<div class="cartao plano">
    <form method="get" action="index.php">
        <input type="hidden" name="p" value="plano">
        <div class="filtros">
            <div>
                <label for="dia">Data</label>
                <input type="date" id="dia" name="dia" value="<?= $dia ?>">
            </div>
            <div>
                <label for="utente">Utente</label>
                <select id="utente" name="utente">
                    <option value="0">Todos</option>
                    <?php foreach ($utentes as $id => $nome): ?>
                        <option value="<?= $id ?>" <?= $id === $idUtente ? 'selected' : '' ?>><?= Vista::e($nome) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="estado">Estado</label>
                <select id="estado" name="estado">
                    <?php foreach ($estados as $valor => $texto): ?>
                        <option value="<?= $valor ?>" <?= $valor === $estado ? 'selected' : '' ?>><?= $texto ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>&nbsp;</label>
                <button type="submit" class="botao">Filtrar</button>
            </div>
        </div>
    </form>

    <p>
        <a href="<?= Vista::e($linkDia('-1 day')) ?>" class="botao botao-pequeno botao-secundario">‹ Dia anterior</a>
        <?php if (!$hoje): ?>
            <a href="index.php?p=plano" class="botao botao-pequeno botao-secundario">Hoje</a>
        <?php endif; ?>
        <a href="<?= Vista::e($linkDia('+1 day')) ?>" class="botao botao-pequeno botao-secundario">Dia seguinte ›</a>
        <a href="index.php?p=tomas/historico<?= $idUtente === 0 ? '' : '&amp;utente=' . $idUtente ?>" class="botao botao-pequeno botao-secundario">Histórico de tomas</a>
    </p>

    <?php if ($vazio): ?>
        <p>Não há tomas previstas para este dia.</p>
    <?php elseif ($tomas === []): ?>
        <p>Nenhuma toma deste dia corresponde aos filtros.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Hora</th>
                <th>Utente</th>
                <th>Medicamento</th>
                <th>Quantidade</th>
                <th>Via</th>
                <th>Estado</th>
                <th>Ações</th>
            </tr>
            <?php foreach ($tomas as $toma): ?>
                <tr <?= $toma->emAtraso() ? 'class="atraso"' : '' ?>>
                    <td><?= date('H:i', strtotime($toma->dataHoraPrevista)) ?></td>
                    <td><a href="index.php?p=tomas/historico&amp;utente=<?= $toma->idUtente ?>" title="Ver o histórico de tomas"><?= Vista::e($toma->nomeUtente) ?></a></td>
                    <td><?= Vista::e($toma->nomeMedicamento . ' ' . $toma->dose) ?></td>
                    <td><?= Vista::e($toma->quantidadeTexto()) ?></td>
                    <td><?= $toma->viaToma->texto() ?></td>
                    <td>
                        <?php if ($toma->emAtraso()): ?>
                            <span class="estado estado-atraso">⚠ Em atraso</span>
                        <?php elseif ($toma->pendente()): ?>
                            <span class="estado estado-pendente">○ Pendente</span>
                        <?php else: ?>
                            <?php if ($toma->sos): ?>
                                <span class="estado estado-sos">✚ SOS</span>
                            <?php endif; ?>
                            <?php if ($toma->estado === EstadoToma::ADMINISTRADA): ?>
                                <span class="estado estado-administrada">✔ Administrada</span>
                            <?php else: ?>
                                <span class="estado estado-nao-administrada">✖ Não administrada</span>
                            <?php endif; ?>
                            <?php if ($toma->validada): ?>
                                <span class="estado estado-validada">✔✔ Validada</span>
                            <?php endif; ?>
                            <div class="texto-2"><?= Vista::e(implode(' · ', array_filter([$toma->motivoTexto(), $toma->observacoes, date('H:i', strtotime($toma->dataHoraReal)), $toma->nomeTecnico]))) ?></div>
                        <?php endif; ?>
                        <?php if ($toma->semStock): ?>
                            <span class="estado estado-atraso">⚠ Sem stock</span>
                        <?php endif; ?>
                    </td>
                    <td class="acoes-toma">
                        <?php if ($toma->semStock): ?>
                            <a href="<?= Vista::e($linkStock($toma)) ?>" class="botao botao-pequeno">Usar stock de outro utente</a>
                        <?php elseif ($toma->pendente() && $registar): ?>
                            <a href="<?= Vista::e($linkToma($toma, 'administrar')) ?>" class="botao botao-pequeno">Administrar</a>
                        <?php elseif (!$toma->pendente() && !$toma->validada && $toma->utenteAtivo): ?>
                            <a href="<?= Vista::e($linkValidar($toma)) ?>" class="botao botao-pequeno">Validar</a>
                        <?php endif; ?>
                        <?php if ($toma->pendente() && $registar): ?>
                            <a href="<?= Vista::e($linkToma($toma, 'nao-administrada')) ?>" class="botao botao-pequeno botao-secundario">Não administrada</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>
