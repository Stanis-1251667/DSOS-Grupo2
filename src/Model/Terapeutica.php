<?php

declare(strict_types=1);

namespace App\Model;

use App\Model\Enums\EstadoTerapeutica;
use App\Model\Enums\TipoTerapeutica;

/**
 * Medicamento que um utente toma, com a quantidade e os horários.
 */
final class Terapeutica
{
    public ?int $idTerapeutica = null; // null enquanto não está gravada
    public int $idUtente;
    public int $idMedicamento;
    public int $idUtilizador; // técnico que a criou
    public float $quantidade;
    public TipoTerapeutica $tipo;
    public EstadoTerapeutica $estado = EstadoTerapeutica::ATIVA;
    public ?string $motivoEstado = null; // da última vez que o estado mudou
    public string $dataInicio;       // AAAA-MM-DD
    public ?string $dataFim = null;  // null se for contínua
    public ?int $maxTomasDia = null;       // só em SOS
    public ?int $intervaloMinHoras = null; // só em SOS
    public ?string $observacoes = null;
    /** @var HorarioToma[] vazio numa SOS */
    public array $horarios = [];

    // Só vêm preenchidos quando se lê da base de dados.
    public string $nomeUtente = '';
    public ?OpcaoMedicamento $medicamento = null;

    /** @return string[] horas das tomas, sem repetir (HH:MM) */
    public function horas(): array
    {
        $horas = array_unique(array_map(fn(HorarioToma $horario) => $horario->hora, $this->horarios));
        sort($horas);
        return $horas;
    }

    /** @return int[] dias da semana, sem repetir */
    public function dias(): array
    {
        $dias = array_unique(array_map(fn(HorarioToma $horario) => $horario->diaSemana, $this->horarios));
        sort($dias);
        return $dias;
    }

    /** Continua ativa, mas a data de fim já passou e por isso saiu do plano do dia. */
    public function foraDoPrazo(): bool
    {
        return $this->estado === EstadoTerapeutica::ATIVA && $this->dataFim !== null && $this->dataFim < date('Y-m-d');
    }
}
