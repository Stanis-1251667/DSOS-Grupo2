<?php

use App\Model\Enums\Perfil;
use App\Util\Vista;

$estados = ['todas' => 'Todas', 'ativas' => 'Ativas', 'desativadas' => 'Desativadas'];
$mensagens = [
    'editada'    => 'Dados da conta guardados.',
    'desativada' => 'Conta desativada. Já não pode entrar na aplicação.',
    'reativada'  => 'Conta reativada.',
];
$mensagem = $mensagens[$filtros['feito'] ?? ''] ?? '';
$totalAtivas = count(array_filter($contas, fn($conta) => $conta->ativo));
?>
<h2>Contas</h2>
<p class="subtitulo">
    <?= count($contas) ?> <?= count($contas) === 1 ? 'conta' : 'contas' ?> ·
    <?= $totalAtivas ?> <?= $totalAtivas === 1 ? 'ativa' : 'ativas' ?>
</p>

<?php if ($mensagem !== ''): ?>
    <div class="mensagem mensagem-ok">&#10003; <?= Vista::e($mensagem) ?></div>
<?php endif; ?>

<form class="cartao filtros" action="index.php" method="get">
    <input type="hidden" name="p" value="contas">
    <div>
        <label for="pesquisa">Nome ou utilizador</label>
        <input type="text" id="pesquisa" name="pesquisa" value="<?= Vista::e($filtros['pesquisa'] ?? '') ?>" size="24">
    </div>
    <?php if ($adminGeral): ?>
        <div>
            <label for="lar">Lar</label>
            <select id="lar" name="lar">
                <option value="">Todos</option>
                <?php foreach ($lares as $lar): ?>
                    <option value="<?= $lar->idLar ?>" <?= ($filtros['lar'] ?? '') === (string) $lar->idLar ? 'selected' : '' ?>><?= Vista::e($lar->nome) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endif; ?>
    <div>
        <label for="perfil">Perfil</label>
        <select id="perfil" name="perfil">
            <option value="">Todos</option>
            <?php foreach (Perfil::cases() as $perfil): ?>
                <?php if ($adminGeral || $perfil !== Perfil::ADMIN_GERAL): ?>
                    <option value="<?= $perfil->value ?>" <?= ($filtros['perfil'] ?? '') === $perfil->value ? 'selected' : '' ?>><?= $perfil->texto() ?></option>
                <?php endif; ?>
            <?php endforeach; ?>
        </select>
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

<p><a href="index.php?p=contas/nova" class="botao"><?= $adminGeral ? 'Nova conta' : 'Novo técnico' ?></a></p>

<?php if ($contas === []): ?>
    <p>Nenhuma conta encontrada.</p>
<?php else: ?>
    <div class="cartao">
        <table>
            <tr>
                <th>Nome e utilizador</th>
                <th><?= $adminGeral ? 'Perfil e lar' : 'Perfil' ?></th>
                <th>Último login</th>
                <th>Estado</th>
                <th></th>
            </tr>
            <?php foreach ($contas as $conta): ?>
                <tr>
                    <td>
                        <?= Vista::e($conta->nome) ?>
                        <?php if ($conta->idUtilizador === $idPropria): ?><span class="texto-2">(a sua conta)</span><?php endif; ?>
                        <div class="texto-2"><?= Vista::e($conta->nomeUtilizador) ?></div>
                    </td>
                    <td>
                        <?= $conta->perfil->texto() ?>
                        <?php if ($adminGeral): ?><div class="texto-2"><?= Vista::e($conta->nomeLar ?? '') ?></div><?php endif; ?>
                    </td>
                    <td><?= $conta->ultimoLogin === null ? 'Nunca entrou' : date('d/m/Y H:i', strtotime($conta->ultimoLogin)) ?></td>
                    <?php if ($conta->ativo): ?>
                        <td><span class="estado estado-administrada">&#10003; Ativa</span></td>
                    <?php else: ?>
                        <td><span class="estado estado-pendente">&#8211; Desativada</span></td>
                    <?php endif; ?>
                    <td>
                        <?php if ($conta->ativo): ?>
                            <a href="index.php?p=contas/editar&amp;id=<?= $conta->idUtilizador ?>" class="botao botao-pequeno botao-secundario">Editar</a>
                            <?php if ($conta->idUtilizador !== $idPropria): ?>
                                <a href="index.php?p=contas/repor-password&amp;id=<?= $conta->idUtilizador ?>" class="botao botao-pequeno botao-secundario">Repor palavra-passe</a>
                                <a href="index.php?p=contas/desativar&amp;id=<?= $conta->idUtilizador ?>" class="botao botao-pequeno botao-secundario">Desativar</a>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="index.php?p=contas/reativar&amp;id=<?= $conta->idUtilizador ?>" class="botao botao-pequeno">Reativar</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>
