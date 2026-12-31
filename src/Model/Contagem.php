<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Uma linha de um top das estatísticas: um medicamento ou um utente e quantas tomas tem.
 */
final class Contagem
{
    public string $nome;
    public string $detalhe; // princípio ativo e marca do medicamento, ou lar do utente
    public int $total;
}
