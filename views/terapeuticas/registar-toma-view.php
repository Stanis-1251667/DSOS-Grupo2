<?php

use App\Model\Enums\MotivoNaoAdministrada;
use App\Util\Formato;
use App\Util\Vista; ?>
<h2><?= Vista::e($titulo) ?></h2>

<?php if ($aviso !== ''): ?>
    <div class="mensagem mensagem-erro">✖ <?= Vista::e($aviso) ?></div>
<?php endif; ?>

<?php if ($toma === null): ?>
    <a href="<?= Vista::e($voltar) ?>" class="botao botao-secundario">Voltar ao plano do dia</a>
<?php else: ?>
    <form class="cartao" action="<?= Vista::e($destino) ?>" method="post">
        <p>
            <strong>Utente:</strong> <?= Vista::e($toma->nomeUtente) ?><br>
            <strong>Medicamento:</strong> <?= Vista::e($toma->nomeMedicamento . ' ' . $toma->dose) ?><br>
            <strong>Quantidade:</strong> <?= Vista::e($toma->quantidadeTexto()) ?> · via <?= mb_strtolower($toma->viaToma->texto()) ?><br>
            <strong>Hora prevista:</strong> <?= Formato::dataHora($toma->dataHoraPrevista) ?>
            <?php if ($toma->indicacoes !== null): ?>
                <br><strong>Indicações:</strong> <?= Vista::e($toma->indicacoes) ?>
            <?php endif; ?>
        </p>

        <?php if ($administrada): ?>
            <div class="campo">
                <label for="data_hora_real">Hora em que foi dada *</label>
                <input type="datetime-local" id="data_hora_real" name="data_hora_real" value="<?= Vista::e($valores['data_hora_real'] ?? '') ?>">
                <div class="erro"><?= Vista::e($erros['data_hora_real'] ?? '') ?></div>
            </div>
        <?php else: ?>
            <div class="campo">
                <label for="motivo">Motivo *</label>
                <select id="motivo" name="motivo">
                    <option value="">Escolha o motivo</option>
                    <?php foreach (MotivoNaoAdministrada::cases() as $motivo): ?>
                        <option value="<?= $motivo->value ?>" <?= ($valores['motivo'] ?? '') === $motivo->value ? 'selected' : '' ?>><?= $motivo->texto() ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="erro"><?= Vista::e($erros['motivo'] ?? '') ?></div>
            </div>
        <?php endif; ?>

        <div class="campo">
            <label for="observacoes">Observações</label>
            <textarea id="observacoes" name="observacoes" maxlength="500"><?= Vista::e($valores['observacoes'] ?? '') ?></textarea>
            <?php if (!$administrada): ?>
                <div class="ajuda">Obrigatórias se o motivo for "Outro".</div>
            <?php endif; ?>
            <div class="erro"><?= Vista::e($erros['observacoes'] ?? '') ?></div>
        </div>

        <div class="acoes">
            <button type="submit" class="botao">Confirmar</button>
            <a href="<?= Vista::e($voltar) ?>" class="botao botao-secundario">Cancelar</a>
        </div>
    </form>
<?php endif; ?>
