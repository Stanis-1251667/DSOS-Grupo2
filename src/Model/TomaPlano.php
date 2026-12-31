<?php

declare(strict_types=1);

namespace App\Model;

use App\Model\Enums\EstadoToma;
use App\Model\Enums\Forma;
use App\Model\Enums\MotivoNaoAdministrada;
use App\Model\Enums\ViaToma;
use App\Util\Formato;

/**
 * Uma linha do plano do dia: uma toma já registada ou uma que ainda está pendente.
 */
final class TomaPlano
{
    private const TOLERANCIA = 60 * 60; // em segundos

    public ?int $idToma = null; // null se estiver pendente
    public int $idTerapeutica;
    public string $dataHoraPrevista;
    public int $idUtente;
    public string $nomeUtente;
    public bool $utenteAtivo = true;
    public int $idMedicamento;
    public string $nomeMedicamento;
    public string $dose;
    public ViaToma $viaToma;
    public Forma $forma;
    public float $quantidade;
    public ?EstadoToma $estado = null; // null se estiver pendente
    public bool $sos = false;
    public ?string $motivo = null;
    public ?string $observacoes = null;
    public ?string $indicacoes = null; // observações da terapêutica
    public ?string $dataHoraReal = null;
    public ?string $nomeTecnico = null;
    public bool $validada = false;
    public ?string $nomeValidador = null; // técnico que a validou
    public bool $semStock = false; // o stock do utente não chega para esta toma

    public function pendente(): bool
    {
        return $this->estado === null;
    }

    /** Pendente há mais de 1 hora (RF3.15). */
    public function emAtraso(): bool
    {
        return $this->pendente() && time() - strtotime($this->dataHoraPrevista) > self::TOLERANCIA;
    }

    /** Ex.: 1 comprimido, 2 comprimidos, 15 ml */
    public function quantidadeTexto(): string
    {
        $numero = Formato::quantidade($this->quantidade);
        if ($this->forma === Forma::OUTRA) {
            return $numero;
        }
        $plural = $this->quantidade > 1 && $this->forma !== Forma::ML ? 's' : '';
        return $numero . ' ' . mb_strtolower($this->forma->texto()) . $plural;
    }

    /** Numa SOS o motivo é texto livre; numa não administrada vem da lista. */
    public function motivoTexto(): string
    {
        if ($this->motivo === null || $this->sos) {
            return $this->motivo ?? '';
        }
        return MotivoNaoAdministrada::tryFrom($this->motivo)?->texto() ?? $this->motivo;
    }
}
