<?php

declare(strict_types=1);

namespace App\DAL\Interfaces;

use App\Model\TomaPlano;

interface ITomaDAL
{
    /** @return TomaPlano[] tomas já registadas no dia (AAAA-MM-DD), incluindo as SOS */
    public function listarRegistadas(int $idLar, string $dia): array;

    /** @return TomaPlano[] tomas marcadas para o dia (AAAA-MM-DD) que ainda não foram registadas */
    public function listarPendentes(int $idLar, string $dia): array;
}
