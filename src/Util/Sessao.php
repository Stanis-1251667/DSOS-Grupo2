<?php

declare(strict_types=1);

namespace App\Util;

/**
 * Sessão do utilizador autenticado (id, nome, perfil e lar).
 */
final class Sessao
{
    public static function iniciar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function entrar(array $utilizador): void
    {
        session_regenerate_id(true);
        $_SESSION['utilizador'] = $utilizador;
    }

    public static function sair(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function utilizador(): ?array
    {
        return $_SESSION['utilizador'] ?? null;
    }

    public static function autenticado(): bool
    {
        return self::utilizador() !== null;
    }
}
