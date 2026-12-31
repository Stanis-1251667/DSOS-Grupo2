<?php

declare(strict_types=1);

namespace App\Util;

final class Formato
{
    private const MESES = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];

    public static function quantidade(float $valor): string
    {
        $texto = number_format($valor, 2, ',', '');
        return rtrim(rtrim($texto, '0'), ',');
    }

    public static function dataHora(string $dataHora): string
    {
        return date('d/m/Y H:i', strtotime($dataHora));
    }

    public static function euros(float $valor): string
    {
        return number_format($valor, 2, ',', ' ') . ' €';
    }

    public static function mes(string $mes): string
    {
        $partes = explode('-', $mes);
        return self::MESES[(int) $partes[1] - 1] . ' de ' . $partes[0];
    }
}
