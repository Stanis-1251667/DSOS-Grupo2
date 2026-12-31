<?php

use App\Model\Enums\EstadoToma;
use App\Util\Formato;
use App\Util\Vista;

$administradas = count(array_filter($tomas, fn($toma) => $toma->estado === EstadoToma::ADMINISTRADA));
?>
<h2><?= Vista::e($titulo) ?></h2>
<p class="subtitulo">Só aparecem as tomas registadas.</p>

<?php if ($aviso !== ''): ?>
    <div class="mensagem mensagem-erro">✖ <?= Vista::e($aviso) ?></div>
<?php endif; ?>

<div class="cartao plano">
    <form method="get" action="index.php">
        <input type="hidden" name="p" value="tomas/historico">
        <div class="filtros">
            <div>
                <label for="utente">Utente</label>
                <select id="utente" name="utente">
                    <option value="">Escolha o utente</option>
                    <?php foreach ($utentes as $id => $nome): ?>
                        <option value="<?= $id ?>" <?= $id === $idUtente ? 'selected' : '' ?>><?= Vista::e($nome) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="de">De</label>
                <input type="date" id="de" name="de" value="<?= $de ?>">
            </div>
            <div>
                <label for="ate">Até</label>
                <input type="date" id="ate" name="ate" value="<?= $ate ?>">
            </div>
            <div>
                <label>&nbsp;</label>
                <button type="submit" class="botao">Filtrar</button>
            </div>
        </div>
    </form>

    <?php if ($tomas !== []): ?>
        <p>Administradas: <strong><?= $administradas ?></strong> · Não administradas: <strong><?= count($tomas) - $administradas ?></strong></p>
        <table>
            <tr>
                <th>Data</th>
                <th>Medicamento</th>
                <th>Quantidade</th>
                <th>Estado</th>
                <th>Motivo</th>
                <th>Técnico</th>
            </tr>
            <?php foreach ($tomas as $toma): ?>
                <tr>
                    <td>
                        <?= Formato::dataHora($toma->dataHoraPrevista) ?>
                        <?php if (!$toma->sos): ?>
                            <div class="texto-2">hora real: <?= Formato::dataHora($toma->dataHoraReal) ?></div>
                        <?php endif; ?>
                    </td>
                    <td><?= Vista::e($toma->nomeMedicamento . ' ' . $toma->dose) ?></td>
                    <td><?= Vista::e($toma->quantidadeTexto()) ?></td>
                    <td>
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
                    </td>
                    <td>
                        <?= Vista::e($toma->motivoTexto()) ?>
                        <div class="texto-2"><?= Vista::e($toma->observacoes ?? '') ?></div>
                    </td>
                    <td>
                        <?= Vista::e($toma->nomeTecnico) ?>
                        <?php if ($toma->nomeValidador !== null): ?>
                            <div class="texto-2">validou: <?= Vista::e($toma->nomeValidador) ?></div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php elseif ($idUtente !== 0 && $aviso === ''): ?>
        <p>Sem tomas neste período.</p>
    <?php endif; ?>
</div>
