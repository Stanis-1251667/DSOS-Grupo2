<?php

use App\Util\Vista;

$estados = ['todos' => 'Todos', 'ativos' => 'Ativos', 'desativados' => 'Desativados'];
$mensagens = [
    'criado'     => 'Lar criado. Ainda não tem administrador.',
    'editado'    => 'Dados do lar guardados.',
    'desativado' => 'Lar desativado. As contas deste lar deixam de poder entrar.',
    'reativado'  => 'Lar reativado. As contas ativas deste lar já podem entrar.',
];
$mensagem = $mensagens[$filtros['feito'] ?? ''] ?? '';
$totalAtivos = count(array_filter($lares, fn($lar) => $lar->ativo));
?>
<h2>Lares</h2>
<p class="subtitulo">
    <?= count($lares) ?> <?= count($lares) === 1 ? 'lar' : 'lares' ?> ·
    <?= $totalAtivos ?> <?= $totalAtivos === 1 ? 'ativo' : 'ativos' ?>
</p>

<?php if ($mensagem !== ''): ?>
    <div class="mensagem mensagem-ok">&#10003; <?= Vista::e($mensagem) ?></div>
<?php endif; ?>

<form class="cartao filtros" action="index.php" method="get">
    <input type="hidden" name="p" value="lares">
    <div>
        <label for="pesquisa">Nome ou localidade</label>
        <input type="text" id="pesquisa" name="pesquisa" value="<?= Vista::e($filtros['pesquisa'] ?? '') ?>" size="30">
    </div>
    <div>
        <label for="estado">Estado</label>
        <select id="estado" name="estado">
            <?php foreach ($estados as $valor => $nomeEstado): ?>
                <option value="<?= $valor ?>" <?= ($filtros['estado'] ?? '') === $valor ? 'selected' : '' ?>><?= $nomeEstado ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label>&nbsp;</label>
        <input type="submit" class="botao botao-secundario" value="Pesquisar">
    </div>
</form>

<p><a href="index.php?p=lares/novo" class="botao">Novo lar</a></p>

<?php if ($lares === []): ?>
    <p>Nenhum lar encontrado.</p>
<?php else: ?>
    <div class="cartao">
        <table>
            <tr>
                <th>Lar e localidade</th>
                <th>Administrador</th>
                <th>Técnicos e utentes</th>
                <th>Estado</th>
                <th></th>
            </tr>
            <?php foreach ($lares as $lar): ?>
                <tr>
                    <td>
                        <?= Vista::e($lar->nome) ?>
                        <div class="texto-2"><?= Vista::e($lar->localidade) ?></div>
                    </td>
                    <?php if ($lar->administrador !== null): ?>
                        <td><?= Vista::e($lar->administrador) ?></td>
                    <?php else: ?>
                        <td><span class="estado estado-atraso">&#9888; Sem administrador</span></td>
                    <?php endif; ?>
                    <td>
                        <?= $lar->totalTecnicos ?> <?= $lar->totalTecnicos === 1 ? 'técnico' : 'técnicos' ?><br>
                        <?= $lar->totalUtentes ?> <?= $lar->totalUtentes === 1 ? 'utente' : 'utentes' ?>
                    </td>
                    <?php if ($lar->ativo): ?>
                        <td><span class="estado estado-administrada">&#10003; Ativo</span></td>
                    <?php else: ?>
                        <td><span class="estado estado-pendente">&#8211; Desativado</span></td>
                    <?php endif; ?>
                    <td>
                        <a href="index.php?p=lares/editar&amp;id=<?= $lar->idLar ?>" class="botao botao-pequeno botao-secundario">Editar</a>
                        <?php if ($lar->ativo && $lar->administrador === null): ?>
                            <a href="index.php?p=contas/nova&amp;lar=<?= $lar->idLar ?>&amp;perfil=ADMIN_LAR" class="botao botao-pequeno">Criar administrador</a>
                        <?php endif; ?>
                        <?php if ($lar->ativo): ?>
                            <a href="index.php?p=lares/desativar&amp;id=<?= $lar->idLar ?>" class="botao botao-pequeno botao-secundario">Desativar</a>
                        <?php else: ?>
                            <a href="index.php?p=lares/reativar&amp;id=<?= $lar->idLar ?>" class="botao botao-pequeno">Reativar</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>
