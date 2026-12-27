<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Importação de medicamentos por CSV, com os totais e as linhas que não foram gravadas.
 */
final class Importacao
{
    public ?int $idImportacao = null; // null enquanto não está gravada
    public int $idUtilizador;
    public string $nomeFicheiro;
    public int $importadas = 0;
    public int $comErro = 0;
    public int $repetidas = 0;
    public array $recusadas = []; // cada uma com: linha, repetida (true ou false) e motivo

    public function lidas(): int
    {
        return $this->importadas + $this->comErro + $this->repetidas;
    }

    public function juntarErro(int $linha, string $motivo): void
    {
        $this->comErro++;
        $this->recusadas[] = ['linha' => $linha, 'repetida' => false, 'motivo' => $motivo];
    }

    public function juntarRepetida(int $linha, string $motivo): void
    {
        $this->repetidas++;
        $this->recusadas[] = ['linha' => $linha, 'repetida' => true, 'motivo' => $motivo];
    }
}
