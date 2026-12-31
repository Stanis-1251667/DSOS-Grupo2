<?php

use App\Util\Vista; ?>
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
