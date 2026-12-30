<?php

use App\Model\Enums\MotivoSos;
use App\Util\Formato;
use App\Util\Vista;

$agora = date('Y-m-d H:i:s');
$quantidade = $valores['quantidade'] ?? (isset($terapeuticas[$escolhida]) ? Formato::quantidade($terapeuticas[$escolhida]->toma->quantidade) : '');
?>
<h2><?= Vista::e($titulo) ?></h2>
<p class="subtitulo">A toma fica no plano do dia, por validar.</p>

<?php if ($aviso !== ''): ?>
    <div class="mensagem mensagem-erro">✖ <?= Vista::e($aviso) ?></div>
<?php endif; ?>

<form class="cartao" method="get" action="index.php">
    <input type="hidden" name="p" value="tomas/sos">
    <div class="campo">
        <label for="utente">Utente *</label>
        <select id="utente" name="utente">
            <option value="">Escolha o utente</option>
            <?php foreach ($utentes as $id => $nome): ?>
                <option value="<?= $id ?>" <?= $id === $idUtente ? 'selected' : '' ?>><?= Vista::e($nome) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="botao botao-secundario">Ver terapêuticas SOS</button>
    </div>
</form>

<?php if ($idUtente !== 0 && $terapeuticas === []): ?>
    <div class="mensagem mensagem-aviso">⚠ Este utente não tem terapêuticas SOS ativas.</div>
    <a href="index.php?p=terapeuticas/nova&amp;utente=<?= $idUtente ?>" class="botao">Nova terapêutica</a>
<?php elseif ($idUtente !== 0): ?>
    <form class="cartao" method="post" action="index.php?p=tomas/sos&amp;utente=<?= $idUtente ?>">
        <table>
            <tr>
                <th>Terapêutica SOS *</th>
                <th>Quantidade · via</th>
                <th>Limites</th>
                <th>Hoje</th>
            </tr>
            <?php foreach ($terapeuticas as $id => $terapeutica): ?>
                <?php $proxima = $terapeutica->proximaHora($agora); ?>
                <tr>
                    <td>
                        <label><input type="radio" name="id_terapeutica" value="<?= $id ?>" data-quantidade="<?= Formato::quantidade($terapeutica->toma->quantidade) ?>" <?= $id === $escolhida ? 'checked' : '' ?>>
                            <?= Vista::e($terapeutica->toma->nomeMedicamento . ' ' . $terapeutica->toma->dose) ?></label>
                        <div class="texto-2"><?= Vista::e($terapeutica->toma->indicacoes ?? '') ?></div>
                    </td>
                    <td><?= Vista::e($terapeutica->toma->quantidadeTexto()) ?> · <?= mb_strtolower($terapeutica->toma->viaToma->texto()) ?></td>
                    <td>Máx. <?= $terapeutica->maxTomasDia ?> por dia · intervalo de <?= $terapeutica->intervaloMinHoras ?> h</td>
                    <td>
                        <?= $terapeutica->tomasNoDia(date('Y-m-d')) ?> de <?= $terapeutica->maxTomasDia ?><br>
                        <?php if ($proxima === $agora): ?>
                            <span class="estado estado-administrada">✔ Pode tomar</span>
                        <?php else: ?>
                            <span class="estado estado-atraso">⚠ Só a partir de <?= Formato::dataHora($proxima) ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <div class="erro"><?= Vista::e($erros['id_terapeutica'] ?? '') ?></div>
        <br>

        <div class="linha-campos">
            <div class="campo">
                <label for="quantidade">Quantidade dada *</label>
                <input type="text" id="quantidade" name="quantidade" value="<?= Vista::e($quantidade) ?>" size="6" maxlength="8" inputmode="decimal">
                <div class="erro"><?= Vista::e($erros['quantidade'] ?? '') ?></div>
            </div>
            <div class="campo">
                <label for="data_hora_real">Hora em que foi dada *</label>
                <input type="datetime-local" id="data_hora_real" name="data_hora_real" value="<?= Vista::e($valores['data_hora_real'] ?? '') ?>">
                <div class="erro"><?= Vista::e($erros['data_hora_real'] ?? '') ?></div>
            </div>
            <div class="campo">
                <label for="motivo">Motivo *</label>
                <select id="motivo" name="motivo">
                    <option value="">Escolha o motivo</option>
                    <?php foreach (MotivoSos::cases() as $motivo): ?>
                        <option value="<?= $motivo->value ?>" <?= ($valores['motivo'] ?? '') === $motivo->value ? 'selected' : '' ?>><?= $motivo->value ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="erro"><?= Vista::e($erros['motivo'] ?? '') ?></div>
            </div>
        </div>

        <div class="campo">
            <label for="observacoes">Observações</label>
            <textarea id="observacoes" name="observacoes" maxlength="500"><?= Vista::e($valores['observacoes'] ?? '') ?></textarea>
            <div class="ajuda">Obrigatórias se o motivo for "Outro".</div>
            <div class="erro"><?= Vista::e($erros['observacoes'] ?? '') ?></div>
        </div>

        <div class="acoes">
            <button type="submit" class="botao">Registar SOS</button>
            <a href="index.php?p=plano" class="botao botao-secundario">Cancelar</a>
        </div>
    </form>
    <script src="js/sos.js"></script>
<?php endif; ?>
