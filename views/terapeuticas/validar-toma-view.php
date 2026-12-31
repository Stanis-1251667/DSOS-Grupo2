<?php

use App\Model\Enums\EstadoToma;
use App\Util\Formato;
use App\Util\Vista; ?>
<h2><?= Vista::e($titulo) ?></h2>

<?php if ($toma === null): ?>
    <div class="mensagem mensagem-erro">✖ <?= Vista::e($aviso) ?></div>
    <a href="<?= Vista::e($voltar) ?>" class="botao botao-secundario">Voltar ao plano do dia</a>
<?php else: ?>
    <form class="cartao" action="<?= Vista::e($destino) ?>" method="post">
        <p>
            <strong>Utente:</strong> <?= Vista::e($toma->nomeUtente) ?><br>
            <strong>Medicamento:</strong> <?= Vista::e($toma->nomeMedicamento . ' ' . $toma->dose) ?><br>
            <strong>Quantidade:</strong> <?= Vista::e($toma->quantidadeTexto()) ?><br>
            <strong>Hora prevista:</strong> <?= Formato::dataHora($toma->dataHoraPrevista) ?><br>
            <strong>Estado:</strong> <?= $toma->estado === EstadoToma::ADMINISTRADA ? 'Administrada' : 'Não administrada' ?><?= $toma->sos ? ' (SOS)' : '' ?><br>
            <?php if ($toma->motivoTexto() !== ''): ?>
                <strong>Motivo:</strong> <?= Vista::e($toma->motivoTexto()) ?><br>
            <?php endif; ?>
            <?php if ($toma->observacoes !== null): ?>
                <strong>Observações:</strong> <?= Vista::e($toma->observacoes) ?><br>
            <?php endif; ?>
            <strong>Registada por:</strong> <?= Vista::e($toma->nomeTecnico) ?>, <?= Formato::dataHora($toma->dataHoraReal) ?>
        </p>

        <?php if ($toma->semStock): ?>
            <div class="mensagem mensagem-aviso">⚠ <?= Vista::e($toma->nomeUtente) ?> não tem stock suficiente para esta toma.</div>
            <a href="index.php?p=stock/usar&amp;toma=<?= $toma->idToma ?>" class="botao">Usar stock de outro utente</a>
        <?php else: ?>
            <p><?= $desconta
                ? 'Ao confirmar, sai ' . Vista::e($toma->quantidadeTexto()) . ' do stock deste utente. Uma toma validada já não se altera.'
                : 'Esta toma não gastou o medicamento, por isso o stock não muda. Uma toma validada já não se altera.' ?></p>
            <button type="submit" class="botao">Confirmar e validar</button>
        <?php endif; ?>
        <a href="<?= Vista::e($voltar) ?>" class="botao botao-secundario">Cancelar</a>
    </form>
<?php endif; ?>
