<?php

use App\Model\Enums\EstadoTerapeutica;
use App\Util\Vista;

$explicacao = match ($novo) {
    EstadoTerapeutica::SUSPENSA => 'Enquanto estiver suspensa, não aparece no plano do dia nem se podem registar tomas.',
    EstadoTerapeutica::ATIVA => 'A terapêutica volta a aparecer no plano do dia.',
    EstadoTerapeutica::TERMINADA => 'A terapêutica acaba hoje e já não se pode retomar nem editar. As tomas registadas ficam guardadas.',
};
?>
<h2><?= Vista::e($titulo) ?></h2>

<?php if ($aviso !== ''): ?>
    <div class="mensagem mensagem-erro">✖ <?= Vista::e($aviso) ?></div>
<?php endif; ?>

<form class="cartao" method="post" action="index.php?p=<?= Vista::e($_GET['p']) ?>&amp;id=<?= $terapeutica->idTerapeutica ?>">
    <p>
        <strong>Utente:</strong> <?= Vista::e($terapeutica->nomeUtente) ?><br>
        <strong>Medicamento:</strong> <?= Vista::e($terapeutica->medicamento->descricao()) ?>
    </p>
    <p><?= $explicacao ?></p>
    <div class="campo">
        <label for="motivo">Motivo *</label>
        <input type="text" id="motivo" name="motivo" value="<?= Vista::e($motivo) ?>" size="50" maxlength="200">
        <div class="erro"><?= Vista::e($erros['motivo'] ?? '') ?></div>
    </div>
    <div class="acoes">
        <button type="submit" class="botao"><?= Vista::e($titulo) ?></button>
        <a href="index.php?p=terapeuticas&amp;utente=<?= $terapeutica->idUtente ?>" class="botao botao-secundario">Cancelar</a>
    </div>
</form>
