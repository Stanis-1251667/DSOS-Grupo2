<?php

declare(strict_types=1);

namespace App\DAL\Interfaces;

use App\Model\Contagem;
use App\Model\TomasLar;

/**
 * As datas são os dias em que as tomas estavam previstas, incluindo o primeiro e o último.
 * Com $idLar a null contam as tomas de todos os lares.
 */
interface IEstatisticaDAL
{
    /** @return Contagem[] medicamentos com mais tomas administradas */
    public function medicamentosMaisUsados(string $de, string $ate, ?int $idLar, int $maximo): array;

    /** @return Contagem[] utentes com mais tomas SOS administradas */
    public function utentesComMaisSos(string $de, string $ate, ?int $idLar, int $maximo): array;

    /**
     * Todos os lares, mesmo os que não têm tomas. Não conta as SOS, que só se registam quando são dadas.
     *
     * @return TomasLar[]
     */
    public function tomasPorLar(string $de, string $ate, ?int $idLar): array;
}
