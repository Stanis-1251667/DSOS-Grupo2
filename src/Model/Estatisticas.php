<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Resultados da página das estatísticas, com os filtros usados para os calcular.
 */
final class Estatisticas
{
    public ?Lar $lar = null; // null são todos os lares
    public string $de;       // datas no formato AAAA-MM-DD
    public string $ate;

    /** @var Lar[] do que tem mais utentes ativos para o que tem menos */
    public array $utentesPorLar = [];
    /** @var TomasLar[] do que tem mais tomas não administradas para o que tem menos */
    public array $tomasPorLar = [];
    /** @var Contagem[] */
    public array $medicamentosMaisUsados = [];
    /** @var Contagem[] */
    public array $utentesComMaisSos = [];
}
