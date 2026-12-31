<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Uma hora num dia da semana. "Todos os dias às 08:00" são sete horários.
 */
final class HorarioToma
{
    public int $diaSemana; // 1 (segunda) a 7 (domingo), como o date('N')
    public string $hora;   // HH:MM

    public function __construct(int $diaSemana, string $hora)
    {
        $this->diaSemana = $diaSemana;
        $this->hora = $hora;
    }
}
