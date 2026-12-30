<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Terapêutica SOS ativa de um utente, com os limites e as tomas recentes.
 */
final class TerapeuticaSos
{
    public TomaPlano $toma; // toma por preencher, com a quantidade receitada
    public string $dataInicio;
    public int $maxTomasDia;
    public int $intervaloMinHoras;
    /** @var string[] datas e horas das tomas SOS dos últimos dias */
    public array $horas = [];

    public function tomasNoDia(string $dia): int
    {
        return count(array_filter($this->horas, fn(string $hora) => str_starts_with($hora, $dia)));
    }

    /**
     * Primeira data e hora, a partir de $momento, que respeita o máximo por dia e o intervalo mínimo.
     * Se devolver $momento, já se pode tomar.
     */
    public function proximaHora(string $momento): string
    {
        $horas = $this->horas;
        sort($horas);
        do {
            $antes = $momento;
            if ($this->tomasNoDia(substr($momento, 0, 10)) >= $this->maxTomasDia) {
                $momento = date('Y-m-d 00:00:00', strtotime(substr($momento, 0, 10) . ' +1 day'));
            }
            foreach ($horas as $hora) {
                // Vale para os dois lados: uma toma registada com atraso também não pode ficar colada à seguinte.
                if (abs(strtotime($momento) - strtotime($hora)) < $this->intervaloMinHoras * 3600) {
                    $momento = date('Y-m-d H:i:s', strtotime($hora) + $this->intervaloMinHoras * 3600);
                }
            }
        } while ($momento !== $antes);
        return $momento;
    }
}
