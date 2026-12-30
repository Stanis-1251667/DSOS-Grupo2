<?php

declare(strict_types=1);

namespace App\Util;

final class Formato
{
    public static function quantidade(float $valor): string
    {
        $texto = number_format($valor, 2, ',', '');
        return rtrim(rtrim($texto, '0'), ',');
    }

    public static function dataHora(string $dataHora): string
    {
        return date('d/m/Y H:i', strtotime($dataHora));
    }
}
