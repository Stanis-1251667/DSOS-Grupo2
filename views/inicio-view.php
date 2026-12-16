<?php use App\Util\Vista; ?>
<h1>Gestão de Terapêuticas</h1>
<p class="estado <?= $estadoBd['ok'] ? 'ok' : 'erro' ?>">
  <?= Vista::e($estadoBd['msg']) ?>
</p>
