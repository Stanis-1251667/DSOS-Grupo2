<?php

use App\Model\Enums\TipoTerapeutica;
use App\Util\Formato;
use App\Util\Vista;

$nomesDias = [1 => 'seg', 2 => 'ter', 3 => 'qua', 4 => 'qui', 5 => 'sex', 6 => 'sáb', 7 => 'dom'];
?>
<h2><?= Vista::e($utente->nome) ?></h2>
<p class="subtitulo">Ficha do utente · <?= Vista::e($utente->nomeLar) ?></p>

<?php if ($mensagem !== ''): ?>
    <div class="mensagem mensagem-ok">&#10003; <?= Vista::e($mensagem) ?></div>
<?php endif; ?>

<div class="cartao">
    <table>
        <tr>
            <th>Número de utente</th>
            <td><?= Vista::e($utente->numeroUtente) ?></td>
            <th>Contacto de emergência</th>
            <td><?= Vista::e($utente->contactoNome ?? '–') ?></td>
        </tr>
        <tr>
            <th>Data de nascimento</th>
            <td><?= Vista::e(date('d/m/Y', strtotime($utente->dataNascimento))) ?> (<?= $utente->idade() ?> anos)</td>
            <th>Telefone</th>
            <td><?= Vista::e($utente->contactoTelefone ?? '–') ?></td>
        </tr>
        <tr>
            <th>Quarto</th>
            <td><?= Vista::e($utente->quarto ?? '–') ?></td>
            <th>Observações</th>
            <td><?= nl2br(Vista::e($utente->observacoes ?? '–')) ?></td>
        </tr>
        <tr>
            <th>Data de entrada</th>
            <td><?= Vista::e(date('d/m/Y', strtotime($utente->dataEntrada))) ?></td>
            <th>Estado</th>
            <?php if ($utente->ativo): ?>
                <td><span class="estado estado-administrada">&#10003; Ativo</span></td>
            <?php else: ?>
                <td><span class="estado estado-pendente">&#8211; Desativado</span></td>
            <?php endif; ?>
        </tr>
    </table>
    <div class="acoes">
        <?php if ($podeGerir): ?>
            <a href="index.php?p=utentes/editar&amp;id=<?= $utente->idUtente ?>" class="botao">Editar</a>
            <?php if ($utente->ativo): ?>
                <a href="index.php?p=utentes/desativar&amp;id=<?= $utente->idUtente ?>" class="botao botao-secundario">Desativar</a>
            <?php else: ?>
                <a href="index.php?p=utentes/reativar&amp;id=<?= $utente->idUtente ?>" class="botao botao-secundario">Reativar</a>
            <?php endif; ?>
        <?php endif; ?>
        <?php if ($podeMudarLar && $utente->ativo): ?>
            <a href="index.php?p=utentes/mudar-lar&amp;id=<?= $utente->idUtente ?>" class="botao botao-secundario">Mudar de lar</a>
        <?php endif; ?>
        <a href="index.php?p=utentes" class="botao botao-secundario">Voltar à lista</a>
    </div>
</div>

<h3>Terapêuticas ativas (<?= count($terapeuticas) ?>)</h3>
<div class="cartao">
    <?php if (count($terapeuticas) === 0): ?>
        <p>Sem terapêuticas ativas.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Medicamento</th>
                <th>Quantidade</th>
                <th>Horário</th>
                <th>Período</th>
            </tr>
            <?php foreach ($terapeuticas as $terapeutica): ?>
                <tr>
                    <td>
                        <?= Vista::e($terapeutica->medicamento->nome . ' ' . $terapeutica->medicamento->dose) ?>
                        <div class="texto-2"><?= Vista::e($terapeutica->observacoes ?? '') ?></div>
                    </td>
                    <td>
                        <?= Formato::quantidade($terapeutica->quantidade) ?>
                        <div class="texto-2"><?= mb_strtolower($terapeutica->medicamento->forma->texto()) ?></div>
                    </td>
                    <td>
                        <?php if ($terapeutica->tipo === TipoTerapeutica::SOS): ?>
                            <span class="estado estado-sos">SOS</span>
                            <div class="texto-2">Quando precisar, até <?= $terapeutica->maxTomasDia ?> por dia</div>
                        <?php else: ?>
                            <?php
                            $dias = [];
                            foreach ($terapeutica->dias() as $dia) {
                                $dias[] = $nomesDias[$dia];
                            }
                            ?>
                            <?= implode(', ', $terapeutica->horas()) ?>
                            <div class="texto-2"><?= count($dias) === 7 ? 'todos os dias' : implode(', ', $dias) ?></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        Desde <?= date('d/m/Y', strtotime($terapeutica->dataInicio)) ?>
                        <div class="texto-2"><?= $terapeutica->dataFim === null ? 'contínua' : 'até ' . date('d/m/Y', strtotime($terapeutica->dataFim)) ?></div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
    <?php if (!$podeGerir && $utente->ativo): ?>
        <div class="acoes">
            <a href="index.php?p=terapeuticas&amp;utente=<?= $utente->idUtente ?>" class="botao botao-secundario">Gerir terapêuticas</a>
        </div>
    <?php endif; ?>
</div>
