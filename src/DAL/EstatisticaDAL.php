<?php

declare(strict_types=1);

namespace App\DAL;

use App\DAL\Interfaces\IEstatisticaDAL;
use App\Exception\DataAccessException;
use App\Model\Contagem;
use App\Model\TomasLar;
use PDOException;

/**
 * Conta as tomas registadas. Uma toma pertence ao lar onde o utente está agora.
 */
final class EstatisticaDAL implements IEstatisticaDAL
{
    public function medicamentosMaisUsados(string $de, string $ate, ?int $idLar, int $maximo): array
    {
        return $this->contar(
            "SELECT CONCAT(medicamento.nome, ' ', medicamento.dose) AS nome,
                    CONCAT(medicamento.principio_ativo, ' · ', medicamento.marca) AS detalhe,
                    COUNT(*) AS total
               FROM toma
               JOIN terapeutica ON terapeutica.id_terapeutica = toma.id_terapeutica
               JOIN utente ON utente.id_utente = terapeutica.id_utente
               JOIN medicamento ON medicamento.id_medicamento = terapeutica.id_medicamento
              WHERE toma.estado = 'ADMINISTRADA'",
            'medicamento.id_medicamento, medicamento.nome, medicamento.dose, medicamento.principio_ativo, medicamento.marca',
            $de,
            $ate,
            $idLar,
            $maximo
        );
    }

    public function utentesComMaisSos(string $de, string $ate, ?int $idLar, int $maximo): array
    {
        return $this->contar(
            "SELECT utente.nome AS nome, lar.nome AS detalhe, COUNT(*) AS total
               FROM toma
               JOIN terapeutica ON terapeutica.id_terapeutica = toma.id_terapeutica
               JOIN utente ON utente.id_utente = terapeutica.id_utente
               JOIN lar ON lar.id_lar = utente.id_lar
              WHERE toma.estado = 'ADMINISTRADA' AND toma.sos = TRUE",
            'utente.id_utente, utente.nome, lar.nome',
            $de,
            $ate,
            $idLar,
            $maximo
        );
    }

    public function tomasPorLar(string $de, string $ate, ?int $idLar): array
    {
        // Os filtros das tomas ficam no LEFT JOIN, e não no WHERE, para não perder os lares sem tomas.
        $sql = "SELECT lar.nome, lar.ativo,
                       COUNT(toma.id_toma) AS registadas,
                       COUNT(CASE WHEN toma.estado = 'NAO_ADMINISTRADA' THEN 1 END) AS nao_administradas
                  FROM lar
                  LEFT JOIN utente ON utente.id_lar = lar.id_lar
                  LEFT JOIN terapeutica ON terapeutica.id_utente = utente.id_utente
                  LEFT JOIN toma ON toma.id_terapeutica = terapeutica.id_terapeutica
                                AND toma.sos = FALSE AND toma.data_hora_prevista BETWEEN ? AND ?";
        $valores = ["$de 00:00:00", "$ate 23:59:59"];
        if ($idLar !== null) {
            $sql .= ' WHERE lar.id_lar = ?';
            $valores[] = $idLar;
        }
        $sql .= ' GROUP BY lar.id_lar, lar.nome, lar.ativo ORDER BY nao_administradas DESC, lar.nome';

        $lares = [];
        foreach ($this->executar($sql, $valores) as $linha) {
            $tomas = new TomasLar();
            $tomas->nomeLar = $linha['nome'];
            $tomas->larAtivo = (bool) $linha['ativo'];
            $tomas->registadas = $linha['registadas'];
            $tomas->naoAdministradas = $linha['nao_administradas'];
            $lares[] = $tomas;
        }
        return $lares;
    }

    /**
     * Junta os filtros ao SELECT, agrupa e devolve as linhas com o total maior.
     *
     * @return Contagem[]
     */
    private function contar(string $select, string $agrupar, string $de, string $ate, ?int $idLar, int $maximo): array
    {
        $sql = $select . ' AND toma.data_hora_prevista BETWEEN ? AND ?';
        $valores = ["$de 00:00:00", "$ate 23:59:59"];
        if ($idLar !== null) {
            $sql .= ' AND utente.id_lar = ?';
            $valores[] = $idLar;
        }
        $sql .= " GROUP BY $agrupar ORDER BY total DESC, nome LIMIT $maximo";

        $contagens = [];
        foreach ($this->executar($sql, $valores) as $linha) {
            $contagem = new Contagem();
            $contagem->nome = $linha['nome'];
            $contagem->detalhe = $linha['detalhe'];
            $contagem->total = $linha['total'];
            $contagens[] = $contagem;
        }
        return $contagens;
    }

    /** Corre o SQL com prepared statements e devolve as linhas. */
    private function executar(string $sql, array $valores): array
    {
        try {
            $comando = ConexaoBD::get()->prepare($sql);
            $comando->execute($valores);
            return $comando->fetchAll();
        } catch (PDOException $e) {
            throw new DataAccessException('Erro ao calcular as estatísticas.', $e->errorInfo[1] ?? 0, $e);
        }
    }
}
