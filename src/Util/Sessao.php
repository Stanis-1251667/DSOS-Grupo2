<?php

declare(strict_types=1);

namespace App\Util;

/**
 * Sessão do utilizador autenticado. Guarda id_utilizador, nome, perfil, id_lar, nome_lar e mudar_password.
 */
final class Sessao
{
    private const MAXIMO_SEM_ATIVIDADE = 30 * 60; // em segundos

    private static bool $expirou = false;

    /** Abre a sessão e termina-a se o utilizador esteve demasiado tempo sem abrir nenhuma página. */
    public static function iniciar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start([
                // Por omissão o PHP pode apagar as sessões ao fim de 24 minutos, antes do nosso limite.
                'gc_maxlifetime'  => 2 * self::MAXIMO_SEM_ATIVIDADE,
                'use_strict_mode' => true,
                'cookie_httponly' => true,
                'cookie_samesite' => 'Lax',
            ]);
        }

        $ultimaAtividade = $_SESSION['ultima_atividade'] ?? 0;
        if (self::autenticado() && time() - $ultimaAtividade > self::MAXIMO_SEM_ATIVIDADE) {
            $_SESSION = [];
            session_regenerate_id(true);
            self::$expirou = true;
        }
        $_SESSION['ultima_atividade'] = time();
    }

    /** Diz se a sessão acabou de terminar, neste pedido, por falta de atividade. */
    public static function expirou(): bool
    {
        return self::$expirou;
    }

    public static function entrar(array $utilizador): void
    {
        session_regenerate_id(true);
        $_SESSION['utilizador'] = $utilizador;
        $_SESSION['token'] = bin2hex(random_bytes(32));
    }

    /** Código secreto desta sessão, que vai em todos os formulários POST (CSRF, RNF06). */
    public static function token(): string
    {
        return $_SESSION['token'] ?? '';
    }

    /** Diz se o formulário veio mesmo de uma página nossa, e não de outro site. */
    public static function tokenValido(mixed $token): bool
    {
        return is_string($token) && self::token() !== '' && hash_equals(self::token(), $token);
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

    /** Diz se o utilizador ainda tem uma palavra-passe temporária. */
    public static function temDeMudarPassword(): bool
    {
        return self::utilizador()['mudar_password'] ?? false;
    }
}
