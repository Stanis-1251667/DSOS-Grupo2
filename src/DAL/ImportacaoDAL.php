<?php

declare(strict_types=1);

namespace App\DAL;

use App\DAL\Interfaces\IImportacaoDAL;
use App\Exception\DataAccessException;
use App\Model\Importacao;
use PDOException;
use PDOStatement;

/**
 * Lê e grava as importações de medicamentos por CSV na base de dados.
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

    public function listar(): array
    {
        $comando = $this->executar(
            'SELECT importacao_csv.*, utilizador.nome AS nome_utilizador
               FROM importacao_csv
               JOIN utilizador ON utilizador.id_utilizador = importacao_csv.id_utilizador
              ORDER BY importacao_csv.data_hora DESC, importacao_csv.id_importacao DESC',
            []
        );

        $importacoes = [];
        foreach ($comando->fetchAll() as $linha) {
            $importacoes[] = $this->criarImportacao($linha);
        }
        return $importacoes;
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
                $importacao->naoImportadas(),
                $importacao->idImportacao,
            ]
        );
    }

    /** Passa uma linha da tabela para um objeto Importacao. A tabela não separa as repetidas das que têm erros. */
    private function criarImportacao(array $linha): Importacao
    {
        $importacao = new Importacao();
        $importacao->idImportacao = $linha['id_importacao'];
        $importacao->idUtilizador = $linha['id_utilizador'];
        $importacao->nomeUtilizador = $linha['nome_utilizador'];
        $importacao->dataHora = $linha['data_hora'];
        $importacao->nomeFicheiro = $linha['nome_ficheiro'];
        $importacao->importadas = $linha['linhas_importadas'];
        $importacao->comErro = $linha['linhas_com_erro'];

        return $importacao;
    }

    /** Corre o SQL com prepared statements. */
    private function executar(string $sql, array $valores): PDOStatement
    {
        try {
            $comando = ConexaoBD::get()->prepare($sql);
            $comando->execute($valores);
            return $comando;
        } catch (PDOException $e) {
            throw new DataAccessException('Erro ao aceder às importações.', $e->errorInfo[1] ?? 0, $e);
        }
    }
}
