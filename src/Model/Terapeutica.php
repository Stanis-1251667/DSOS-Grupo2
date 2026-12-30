<?php

declare(strict_types=1);

namespace App\Model;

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
    public string $dataInicio;       // AAAA-MM-DD
    public ?string $dataFim = null;  // null se for contínua
    public ?int $maxTomasDia = null;       // só em SOS
    public ?int $intervaloMinHoras = null; // só em SOS
    public ?string $observacoes = null;
    /** @var HorarioToma[] vazio numa SOS */
    public array $horarios = [];
}
