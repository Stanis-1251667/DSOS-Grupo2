<?php

declare(strict_types=1);

namespace App\DAL;

use App\Exception\DataAccessException;
use App\Util\Env;
use PDO;
use PDOException;

/**
 * Ligação única à base de dados MySQL, com os dados do .env.
 * As classes ...DAL usam ConexaoBD::get(); os controladores nunca a usam diretamente.
 */
final class ConexaoBD
{
    private static ?PDO $pdo = null;

    public static function get(): PDO
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }
        if (!Env::existe()) {
            throw new DataAccessException('Falta o ficheiro .env: copia o .env.example para .env.');
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            Env::get('DB_HOST', 'localhost'),
            Env::get('DB_PORT', '3306'),
            Env::get('DB_DATABASE', '')
        );
        try {
            self::$pdo = new PDO($dsn, Env::get('DB_USER', 'root'), Env::get('DB_PASSWORD', ''), [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            throw new DataAccessException('Sem ligação à base de dados: ' . $e->getMessage(), 0, $e);
        }
        return self::$pdo;
    }

    public static function testarLigacao(): bool
    {
        self::get()->query('SELECT 1');
        return true;
    }
}
