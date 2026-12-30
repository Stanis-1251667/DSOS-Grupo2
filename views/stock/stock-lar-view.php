 <?php

    use App\Util\Formato;
    use App\Util\Vista;

    $textosEstado = ['ok' => '✔ Em stock', 'baixo' => '⚠ Stock baixo', 'esgotado' => '✖ Esgotado'];
    ?>
 <h2>Stock do lar</h2>
 <p class="subtitulo"><?= Vista::e($nomeLar) ?> · soma dos stocks de todos os utentes</p>

 <form class="cartao" method="get" action="index.php">
     <input type="hidden" name="p" value="stock/lar">
     <div class="filtros">
         <div>
             <label for="pesquisa">Nome ou princípio ativo</label>
             <input id="pesquisa" name="pesquisa" type="search" value="<?= Vista::e($pesquisa) ?>">
         </div>
         <div>
             <label>&nbsp;</label>
             <button type="submit" class="botao">Pesquisar</button>
         </div>
     </div>
 </form>

 <section class="cartao">
     <h3>Medicamentos</h3>
     <?php if ($totais === [] && $pesquisa !== ''): ?>
         <p>Nenhum medicamento em stock corresponde à pesquisa.</p>
     <?php elseif ($totais === []): ?>
         <p>O lar ainda não tem medicamentos em stock.</p>
     <?php else: ?>
         <table>
             <tr>
                 <th>Medicamento</th>
                 <th class="coluna-numero">Total no lar</th>
                 <th class="coluna-numero">Utentes</th>
                 <th class="coluna-numero">A encomendar</th>
                 <th></th>
             </tr>
             <?php foreach ($totais as $total): ?>
                 <tr class="<?= $total->idMedicamento === $idMedicamento ? 'escolhida' : '' ?>">
                     <td><?= Vista::e($total->nomeMedicamento . ' ' . $total->dose) ?></td>
                     <td class="coluna-numero"><?= Formato::quantidade($total->quantidadeTotal) ?></td>
                     <td class="coluna-numero"><?= $total->totalUtentes ?></td>
                     <td class="coluna-numero"><?= $total->totalAEncomendar ?></td>
                     <td><a href="index.php?p=stock/lar&amp;pesquisa=<?= urlencode($pesquisa) ?>&amp;medicamento=<?= $total->idMedicamento ?>#detalhe" class="botao botao-pequeno botao-secundario">Ver por utente</a></td>
                 </tr>
             <?php endforeach; ?>
         </table>
     <?php endif; ?>
 </section>

 <?php if ($stocks !== []): ?>
     <section class="cartao" id="detalhe">
         <h3><?= Vista::e($stocks[0]->nomeMedicamento . ' ' . $stocks[0]->dose) ?> por utente</h3>
         <table>
             <tr>
                 <th>Utente</th>
                 <th class="coluna-numero">Quantidade</th>
                 <th class="coluna-numero">Mínimo</th>
                 <th>Estado</th>
             </tr>
             <?php foreach ($stocks as $stock): ?>
                 <tr>
                     <td><a href="index.php?p=stock/utente&amp;utente=<?= $stock->idUtente ?>"><?= Vista::e($stock->nomeUtente) ?></a></td>
                     <td class="coluna-numero"><?= Formato::quantidade($stock->quantidade) ?></td>
                     <td class="coluna-numero"><?= Formato::quantidade($stock->quantidadeMinima) ?></td>
                     <td>
                        <span class="estado estado-<?= $stock->estado() ?>"><?= $textosEstado[$stock->estado()] ?></span>
                        <?php if ($stock->estado() !== 'ok' && $stock->dataEncomenda !== null): ?>Encomendado<?php endif; ?>
                    </td>
                 </tr>
             <?php endforeach; ?>
         </table>
     </section>
 <?php endif; ?>
