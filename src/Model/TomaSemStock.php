<?php

declare(strict_types=1);

namespace App\Model;

final class TomaSemStock
{
    public ?int $idToma = null;
    public int $idTerapeutica;
    public string $dataHoraPrevista;
    public int $idUtente;
    public string $nomeUtente;
    public int $idMedicamento;
    public string $nomeMedicamento;
    public string $dose;
    public float $quantidade;
    public bool $sos = false;
    public string $estado = 'ADMINISTRADA';
    public ?string $motivo = null;
    public bool $validada = false;
}
