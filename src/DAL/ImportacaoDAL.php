<?php

declare(strict_types=1);

namespace App\DAL;

use App\DAL\Interfaces\IImportacaoDAL;
use App\Exception\DataAccessException;
use App\Model\Importacao;
use PDOException;

/**
 * Grava as importações de medicamentos por CSV na base de dados.
 */
final class ImportacaoDAL implements IImportacaoDAL
{
    public function iniciarTransacao(): void
    {
        ConexaoBD::get()->beginTransaction();
    }

    public function confirmar(): void
    {
        ConexaoBD::get()->commit();
    }

    public function cancelar(): void
    {
        ConexaoBD::get()->rollBack();
    }

    public function registar(Importacao $importacao): int
    {
        $this->executar(
            'INSERT INTO importacao_csv (id_utilizador, nome_ficheiro, linhas_importadas, linhas_com_erro)
             VALUES (?, ?, 0, 0)',
            [$importacao->idUtilizador, $importacao->nomeFicheiro]
        );

        return (int) ConexaoBD::get()->lastInsertId();
    }

    /** As linhas_com_erro são todas as que não foram gravadas, por isso incluem as repetidas. */
    public function atualizarTotais(Importacao $importacao): void
    {
        $this->executar(
            'UPDATE importacao_csv SET linhas_importadas = ?, linhas_com_erro = ? WHERE id_importacao = ?',
            [
                $importacao->importadas,
                $importacao->comErro + $importacao->repetidas,
                $importacao->idImportacao,
            ]
        );
    }

    private function executar(string $sql, array $valores): void
    {
        try {
            ConexaoBD::get()->prepare($sql)->execute($valores);
        } catch (PDOException $e) {
            throw new DataAccessException('Erro ao gravar a importação.', $e->errorInfo[1] ?? 0, $e);
        }
    }
}
