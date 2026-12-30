<?php

declare(strict_types=1);

namespace App\BLL;

use App\DAL\EstatisticaDAL;
use App\DAL\Interfaces\IEstatisticaDAL;
use App\Exception\ValidacaoException;
use App\Model\Estatisticas;
use App\Model\Lar;

/**
 * Regras das estatísticas (UC1.14). Só o administrador geral abre esta página (ver Permissoes).
 */
final class EstatisticaBLL
{
    private const DIAS_POR_OMISSAO = 30; // a contar com o último dia
    private const MAXIMO_TOP = 10;

    private IEstatisticaDAL $dal;

    public function __construct()
    {
        $this->dal = new EstatisticaDAL();
    }

    /** @return Lar[] lares para o filtro */
    public function lares(): array
    {
        return (new LarBLL())->pesquisar([]);
    }

    /**
     * Calcula as estatísticas com os filtros do ecrã: lar, de e ate. Um filtro vazio não conta:
     * são todos os lares e os últimos 30 dias. Lança ValidacaoException se as datas estiverem erradas.
     */
    public function calcular(array $filtros): Estatisticas
    {
        $lares = $this->lares();
        $estatisticas = new Estatisticas();
        foreach ($lares as $lar) {
            if ((string) $lar->idLar === ($filtros['lar'] ?? '')) {
                $estatisticas->lar = $lar;
            }
        }
        $this->preencherDatas($estatisticas, $filtros);

        $idLar = $estatisticas->lar?->idLar;
        $de = $estatisticas->de;
        $ate = $estatisticas->ate;
        $estatisticas->utentesPorLar = $estatisticas->lar === null ? $this->ordenarPorUtentes($lares) : [$estatisticas->lar];
        $estatisticas->tomasPorLar = $this->dal->tomasPorLar($de, $ate, $idLar);
        $estatisticas->medicamentosMaisUsados = $this->dal->medicamentosMaisUsados($de, $ate, $idLar, self::MAXIMO_TOP);
        $estatisticas->utentesComMaisSos = $this->dal->utentesComMaisSos($de, $ate, $idLar, self::MAXIMO_TOP);

        return $estatisticas;
    }

    private function preencherDatas(Estatisticas $estatisticas, array $filtros): void
    {
        $de = $this->lerData($filtros['de'] ?? '');
        $ate = $this->lerData($filtros['ate'] ?? '') ?? date('Y-m-d');
        // Sem data de início, são os 30 dias que acabam na data de fim.
        $de ??= date('Y-m-d', strtotime($ate . ' -' . (self::DIAS_POR_OMISSAO - 1) . ' days'));

        if ($de > $ate) {
            throw new ValidacaoException('A data de início não pode ser depois da data de fim.');
        }
        $estatisticas->de = $de;
        $estatisticas->ate = $ate;
    }

    /** Devolve a data (AAAA-MM-DD), ou null se o filtro estiver vazio. */
    private function lerData(mixed $texto): ?string
    {
        if ($texto === '') {
            return null;
        }
        // checkdate() recusa dias que não existem, como 31 de fevereiro.
        if (!is_string($texto) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $texto, $partes)
            || !checkdate((int) $partes[2], (int) $partes[3], (int) $partes[1])) {
            throw new ValidacaoException('Indique datas válidas.');
        }
        return $texto;
    }

    /**
     * @param Lar[] $lares por ordem do nome
     * @return Lar[] do que tem mais utentes ativos para o que tem menos
     */
    private function ordenarPorUtentes(array $lares): array
    {
        usort($lares, fn(Lar $a, Lar $b) => $b->totalUtentes <=> $a->totalUtentes);
        return $lares;
    }
}
