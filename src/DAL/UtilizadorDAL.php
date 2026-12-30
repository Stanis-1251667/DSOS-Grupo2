<?php

declare(strict_types=1);

namespace App\DAL;

use App\DAL\Interfaces\IUtilizadorDAL;
use App\Exception\DataAccessException;
use App\Model\Enums\Perfil;
use App\Model\Utilizador;
use PDOException;
use PDOStatement;

/**
 * Lê e grava as contas na base de dados.
 */
final class UtilizadorDAL implements IUtilizadorDAL
{
    // LEFT JOIN porque o administrador geral não tem lar.
    private const SELECT = 'SELECT utilizador.*, lar.nome AS nome_lar, lar.ativo AS lar_ativo
                              FROM utilizador
                              LEFT JOIN lar ON lar.id_lar = utilizador.id_lar';

    public function obterPorNomeUtilizador(string $nomeUtilizador): ?Utilizador
    {
        $linha = $this->executar(self::SELECT . ' WHERE utilizador.nome_utilizador = ?', [$nomeUtilizador])->fetch();

        return $linha ? $this->criarUtilizador($linha) : null;
    }

    public function obterPorId(int $idUtilizador): ?Utilizador
    {
        $linha = $this->executar(self::SELECT . ' WHERE utilizador.id_utilizador = ?', [$idUtilizador])->fetch();

        return $linha ? $this->criarUtilizador($linha) : null;
    }

    public function registarUltimoLogin(int $idUtilizador): void
    {
        $this->executar('UPDATE utilizador SET ultimo_login = NOW() WHERE id_utilizador = ?', [$idUtilizador]);
    }

    public function mudarPassword(int $idUtilizador, string $passwordHash): void
    {
        $this->executar(
            'UPDATE utilizador SET password_hash = ?, mudar_password = FALSE WHERE id_utilizador = ?',
            [$passwordHash, $idUtilizador]
        );
    }

    /** Passa uma linha da tabela para um objeto Utilizador. */
    private function criarUtilizador(array $linha): Utilizador
    {
        $utilizador = new Utilizador();
        $utilizador->idUtilizador = $linha['id_utilizador'];
        $utilizador->idLar = $linha['id_lar'];
        $utilizador->nome = $linha['nome'];
        $utilizador->nomeUtilizador = $linha['nome_utilizador'];
        $utilizador->passwordHash = $linha['password_hash'];
        $utilizador->perfil = Perfil::from($linha['perfil']);
        $utilizador->ativo = (bool) $linha['ativo'];
        $utilizador->mudarPassword = (bool) $linha['mudar_password'];
        $utilizador->nomeLar = $linha['nome_lar'];
        $utilizador->larAtivo = $linha['lar_ativo'] === null ? null : (bool) $linha['lar_ativo'];

        return $utilizador;
    }

    /** Corre o SQL com prepared statements. O código da exceção é o do MySQL (1062 = valor repetido). */
    private function executar(string $sql, array $valores): PDOStatement
    {
        try {
            $comando = ConexaoBD::get()->prepare($sql);
            $comando->execute($valores);
            return $comando;
        } catch (PDOException $e) {
            throw new DataAccessException('Erro ao aceder às contas.', $e->errorInfo[1] ?? 0, $e);
        }
    }
}
