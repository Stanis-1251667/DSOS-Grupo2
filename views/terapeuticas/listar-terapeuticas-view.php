<?php

use App\Model\Enums\EstadoTerapeutica;
use App\Model\Enums\TipoTerapeutica;
use App\Util\Formato;
use App\Util\Vista;

$nomesDias = [1 => 'seg', 2 => 'ter', 3 => 'qua', 4 => 'qui', 5 => 'sex', 6 => 'sáb', 7 => 'dom'];
$data = fn(string $dia) => date('d/m/Y', strtotime($dia));
$mensagens = [
    'alterada' => 'Terapêutica alterada.',
    'suspensa' => 'Terapêutica suspensa.',
    'retomada' => 'Terapêutica retomada.',
    'terminada' => 'Terapêutica terminada.',
];
?>
<h2><?= Vista::e($titulo) ?></h2>

<?php if (isset($mensagens[$feito])): ?>
    <div class="mensagem mensagem-ok">✔ <?= $mensagens[$feito] ?></div>
<?php endif; ?>

<form class="cartao" method="get" action="index.php">
    <input type="hidden" name="p" value="terapeuticas">
    <div class="campo">
        <label for="utente">Utente</label>
        <select id="utente" name="utente">
            <option value="">Escolha o utente</option>
            <?php foreach ($utentes as $id => $nome): ?>
                <option value="<?= $id ?>" <?= $id === $idUtente ? 'selected' : '' ?>><?= Vista::e($nome) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="botao botao-secundario">Ver terapêuticas</button>
    </div>
</form>

<?php if ($idUtente !== 0): ?>
    <div class="cartao plano">
        <p><a href="index.php?p=terapeuticas/nova&amp;utente=<?= $idUtente ?>" class="botao">Nova terapêutica</a></p>
        <?php if ($terapeuticas === []): ?>
            <p>Sem terapêuticas.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Medicamento</th>
                    <th>Quantidade</th>
                    <th>Quando</th>
                    <th>Período</th>
                    <th>Estado</th>
                    <th>Ações</th>
                </tr>
                <?php foreach ($terapeuticas as $terapeutica): ?>
                    <?php
                    $id = $terapeutica->idTerapeutica;
                    $dias = $terapeutica->dias();
                    ?>
                    <tr>
                        <td>
                            <?= Vista::e($terapeutica->medicamento->nome . ' ' . $terapeutica->medicamento->dose) ?>
                            <div class="texto-2"><?= Vista::e($terapeutica->observacoes ?? '') ?></div>
                        </td>
                        <td>
                            <?= Formato::quantidade($terapeutica->quantidade) ?>
                            <div class="texto-2"><?= mb_strtolower($terapeutica->medicamento->forma->texto() . ' · ' . $terapeutica->medicamento->viaToma->texto()) ?></div>
                        </td>
                        <td>
                            <?php if ($terapeutica->tipo === TipoTerapeutica::SOS): ?>
                                <span class="estado estado-sos">✚ SOS</span>
                                <div class="texto-2">Máx. <?= $terapeutica->maxTomasDia ?> por dia · intervalo de <?= $terapeutica->intervaloMinHoras ?> h</div>
                            <?php else: ?>
                                <?= implode(', ', $terapeutica->horas()) ?>
                                <div class="texto-2"><?= count($dias) === 7 ? 'todos os dias' : implode(', ', array_map(fn(int $dia) => $nomesDias[$dia], $dias)) ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?= $data($terapeutica->dataInicio) ?>
                            <div class="texto-2"><?= $terapeutica->dataFim === null ? 'contínua' : 'até ' . $data($terapeutica->dataFim) ?></div>
                        </td>
                        <td>
                            <?php if ($terapeutica->estado === EstadoTerapeutica::ATIVA): ?>
                                <span class="estado estado-administrada">✔ Ativa</span>
                            <?php elseif ($terapeutica->estado === EstadoTerapeutica::SUSPENSA): ?>
                                <span class="estado estado-atraso">⏸ Suspensa</span>
                            <?php else: ?>
                                <span class="estado estado-pendente">■ Terminada</span>
                            <?php endif; ?>
                            <?php if ($terapeutica->foraDoPrazo()): ?>
                                <span class="estado estado-atraso">⚠ Prazo acabou</span>
                            <?php endif; ?>
                            <div class="texto-2"><?= Vista::e($terapeutica->motivoEstado ?? '') ?></div>
                        </td>
                        <td class="acoes-toma">
                            <?php if ($terapeutica->estado !== EstadoTerapeutica::TERMINADA): ?>
                                <a href="index.php?p=terapeuticas/editar&amp;id=<?= $id ?>" class="botao botao-pequeno">Editar</a>
                                <?php if ($terapeutica->estado === EstadoTerapeutica::ATIVA): ?>
                                    <a href="index.php?p=terapeuticas/suspender&amp;id=<?= $id ?>" class="botao botao-pequeno botao-secundario">Suspender</a>
                                <?php else: ?>
                                    <a href="index.php?p=terapeuticas/retomar&amp;id=<?= $id ?>" class="botao botao-pequeno botao-secundario">Retomar</a>
                                <?php endif; ?>
                                <a href="index.php?p=terapeuticas/terminar&amp;id=<?= $id ?>" class="botao botao-pequeno botao-secundario">Terminar</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
<?php endif; ?>
