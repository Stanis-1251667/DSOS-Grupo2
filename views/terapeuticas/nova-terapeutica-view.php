<?php

use App\Util\Vista;

$nomesDias = [1 => 'Seg', 2 => 'Ter', 3 => 'Qua', 4 => 'Qui', 5 => 'Sex', 6 => 'Sáb', 7 => 'Dom'];
$escolhido = $medicamentos[(int) ($valores['id_medicamento'] ?? 0)] ?? null;
$fixo = $editar ? 'disabled' : ''; // ao editar, há campos que só se veem
$sos = ($valores['tipo'] ?? '') === 'SOS';
?>
<h2><?= Vista::e($titulo) ?></h2>
<p class="subtitulo">Os campos com * são obrigatórios.</p>

<?php if ($criada): ?>
    <div class="mensagem mensagem-ok">✔ Terapêutica criada.</div>
<?php endif; ?>
<?php if ($aviso !== ''): ?>
    <div class="mensagem mensagem-erro">✖ <?= Vista::e($aviso) ?></div>
<?php endif; ?>

<?php if ($editar): ?>
    <div class="mensagem mensagem-aviso">⚠ As tomas já registadas não mudam. Se mudar os horários, a hora nova também aparece por registar hoje e nos dias anteriores, mesmo que a antiga já tenha sido dada.</div>
<?php endif; ?>

<form class="cartao" action="<?= Vista::e($destino) ?>" method="post">
    <div class="campo">
        <label for="id_utente">Utente *</label>
        <select id="id_utente" name="id_utente" <?= $fixo ?>>
            <option value="">Escolha o utente</option>
            <?php foreach ($utentes as $id => $nome): ?>
                <option value="<?= $id ?>" <?= ($valores['id_utente'] ?? '') === (string) $id ? 'selected' : '' ?>><?= Vista::e($nome) ?></option>
            <?php endforeach; ?>
        </select>
        <div class="erro"><?= Vista::e($erros['id_utente'] ?? '') ?></div>
    </div>
    <div class="campo">
        <label for="id_medicamento">Medicamento *</label>
        <select id="id_medicamento" name="id_medicamento" <?= $fixo ?>>
            <option value="">Escolha o medicamento</option>
            <?php foreach ($medicamentos as $id => $medicamento): ?>
                <option value="<?= $id ?>" data-dose="<?= Vista::e($medicamento->dose) ?>" data-via="<?= $medicamento->viaToma->texto() ?>" data-forma="<?= $medicamento->forma->texto() ?>" <?= $medicamento === $escolhido ? 'selected' : '' ?>><?= Vista::e($medicamento->descricao()) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (!$editar): ?>
            <div class="ajuda">Só aparecem medicamentos ativos.</div>
        <?php endif; ?>
        <div class="erro"><?= Vista::e($erros['id_medicamento'] ?? '') ?></div>
    </div>

    <div class="linha-campos">
        <div class="campo">
            <label for="quantidade">Quantidade por toma *</label>
            <input type="text" id="quantidade" name="quantidade" value="<?= Vista::e($valores['quantidade'] ?? '') ?>" size="6" maxlength="8" inputmode="decimal">
            <div class="ajuda">É o que se desconta ao stock em cada toma.</div>
            <div class="erro"><?= Vista::e($erros['quantidade'] ?? '') ?></div>
        </div>
        <div class="campo">
            <label for="forma">Forma</label>
            <input type="text" id="forma" value="<?= $escolhido?->forma->texto() ?>" size="12" disabled>
        </div>
        <div class="campo">
            <label for="dose">Dose</label>
            <input type="text" id="dose" value="<?= Vista::e($escolhido?->dose) ?>" size="12" disabled>
        </div>
        <div class="campo">
            <label for="via">Via</label>
            <input type="text" id="via" value="<?= $escolhido?->viaToma->texto() ?>" size="12" disabled>
        </div>
    </div>

    <fieldset class="campo">
        <legend>Tipo *</legend>
        <div class="opcoes">
            <label><input type="radio" name="tipo" value="FIXA" <?= $fixo ?> <?= $sos ? '' : 'checked' ?>> Fixa (com horários)</label>
            <label><input type="radio" name="tipo" value="SOS" <?= $fixo ?> <?= $sos ? 'checked' : '' ?>> SOS (só quando é preciso)</label>
        </div>
        <div class="erro"><?= Vista::e($erros['tipo'] ?? '') ?></div>
    </fieldset>

    <div id="limites-sos" <?= $sos ? '' : 'hidden' ?>>
        <div class="linha-campos">
            <div class="campo">
                <label for="max_tomas_dia">Máximo de tomas por dia *</label>
                <input type="number" id="max_tomas_dia" name="max_tomas_dia" value="<?= Vista::e($valores['max_tomas_dia'] ?? '') ?>" min="1" max="24">
                <div class="erro"><?= Vista::e($erros['max_tomas_dia'] ?? '') ?></div>
            </div>
            <div class="campo">
                <label for="intervalo_min_horas">Intervalo mínimo entre tomas (horas) *</label>
                <input type="number" id="intervalo_min_horas" name="intervalo_min_horas" value="<?= Vista::e($valores['intervalo_min_horas'] ?? '') ?>" min="0" max="72">
                <div class="erro"><?= Vista::e($erros['intervalo_min_horas'] ?? '') ?></div>
            </div>
        </div>
    </div>

    <div id="horarios" <?= $sos ? 'hidden' : '' ?>>
        <fieldset class="campo">
            <legend>Horas das tomas *</legend>
            <div id="horas" class="opcoes">
                <?php foreach ($horas as $hora): ?>
                    <span class="hora">
                        <input type="time" name="horas[]" value="<?= Vista::e($hora) ?>" aria-label="Hora da toma">
                        <button type="button" class="botao botao-pequeno botao-secundario tirar-hora" aria-label="Tirar esta hora">✖</button>
                    </span>
                <?php endforeach; ?>
                <button type="button" id="juntar-hora" class="botao botao-pequeno botao-secundario">+ Adicionar hora</button>
            </div>
            <div class="erro"><?= Vista::e($erros['horas'] ?? '') ?></div>
        </fieldset>

        <fieldset class="campo">
            <legend>Dias da semana *</legend>
            <div id="dias" class="opcoes">
                <label><input type="checkbox" id="todos-os-dias" <?= count($dias) === 7 ? 'checked' : '' ?>> <strong>Todos os dias</strong></label>
                <?php foreach ($nomesDias as $dia => $nome): ?>
                    <label><input type="checkbox" name="dias[]" value="<?= $dia ?>" <?= in_array((string) $dia, $dias, true) ? 'checked' : '' ?>> <?= $nome ?></label>
                <?php endforeach; ?>
            </div>
            <div class="erro"><?= Vista::e($erros['dias'] ?? '') ?></div>
        </fieldset>
    </div>

    <div class="linha-campos">
        <div class="campo">
            <label for="data_inicio">Data de início *</label>
            <input type="date" id="data_inicio" name="data_inicio" value="<?= Vista::e($valores['data_inicio'] ?? '') ?>" <?= $fixo ?>>
            <div class="erro"><?= Vista::e($erros['data_inicio'] ?? '') ?></div>
        </div>
        <div class="campo">
            <label for="data_fim">Data de fim</label>
            <input type="date" id="data_fim" name="data_fim" value="<?= Vista::e($valores['data_fim'] ?? '') ?>">
            <div class="ajuda">Deixe vazia se for contínua.</div>
            <div class="erro"><?= Vista::e($erros['data_fim'] ?? '') ?></div>
        </div>
    </div>

    <div class="campo">
        <label for="observacoes">Observações</label>
        <textarea id="observacoes" name="observacoes" maxlength="500"><?= Vista::e($valores['observacoes'] ?? '') ?></textarea>
        <div class="erro"><?= Vista::e($erros['observacoes'] ?? '') ?></div>
    </div>

    <?php if ($repetida !== ''): ?>
        <div class="mensagem mensagem-aviso">⚠ Este utente já tem uma terapêutica ativa com este medicamento. Quer guardar mesmo assim?</div>
    <?php endif; ?>
    <div class="acoes">
        <?php if ($repetida !== ''): ?>
            <button type="submit" class="botao" name="confirmar" value="<?= Vista::e($repetida) ?>">Guardar mesmo assim</button>
        <?php else: ?>
            <button type="submit" class="botao"><?= $editar ? 'Guardar alterações' : 'Guardar terapêutica' ?></button>
        <?php endif; ?>
        <a href="<?= Vista::e($voltar) ?>" class="botao botao-secundario">Cancelar</a>
    </div>
</form>
<script src="js/terapeutica.js"></script>
