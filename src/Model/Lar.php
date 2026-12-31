<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Lar da empresa. O administrador e os totais só contam contas e utentes ativos.
 */
final class Lar
{
    public ?int $idLar = null; // null enquanto não está gravado
    public string $nome;
    public string $morada;
    public string $codigoPostal;
    public string $localidade;
    public ?string $telefone = null;
    public ?string $email = null;
    public bool $ativo = true;
    public ?string $administrador = null; // null se o lar não tiver administrador
    public int $totalTecnicos = 0;
    public int $totalUtentes = 0;
}
