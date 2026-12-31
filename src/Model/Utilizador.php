<?php

declare(strict_types=1);

namespace App\Model;

use App\Model\Enums\Perfil;

/**
 * Conta de uma pessoa que usa a aplicação.
 */
final class Utilizador
{
    public ?int $idUtilizador = null; // null enquanto não está gravado
    public ?int $idLar = null;        // o administrador geral não tem lar
    public string $nome;
    public string $nomeUtilizador;
    public ?string $email = null;
    public string $passwordHash;
    public Perfil $perfil;
    public bool $ativo = true;
    public bool $mudarPassword = true; // tem uma palavra-passe temporária
    public ?string $ultimoLogin = null; // null se nunca entrou
    public ?string $nomeLar = null;
    public ?bool $larAtivo = null;

    /** Uma conta só entra se estiver ativa e, tendo lar, se o lar também estiver. */
    public function podeEntrar(): bool
    {
        return $this->ativo && $this->larAtivo !== false;
    }
}
