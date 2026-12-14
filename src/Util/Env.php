<?php

declare(strict_types=1);

namespace App\Util;

/**
 * Lê o ficheiro .env (linhas CHAVE=valor) para não ter credenciais no código.
 */
final class Env
{
    private static array $valores = [];

    public static function carregar(string $ficheiro): void
    {
        if (!is_file($ficheiro)) {
            return;
        }
        foreach (file($ficheiro, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linha) {
            $linha = trim($linha);
            if ($linha === '' || str_starts_with($linha, '#') || !str_contains($linha, '=')) {
                continue;
            }
            [$chave, $valor] = explode('=', $linha, 2);
            self::$valores[trim($chave)] = trim($valor);
        }
    }

    public static function get(string $chave, ?string $omissao = null): ?string
    {
        return self::$valores[$chave] ?? $omissao;
    }

    public static function existe(): bool
    {
        return self::$valores !== [];
    }
}
