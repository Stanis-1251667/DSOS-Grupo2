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

    public function reporPassword(int $idUtilizador, string $passwordHash): void
    {
        $this->executar(
            'UPDATE utilizador SET password_hash = ?, mudar_password = TRUE WHERE id_utilizador = ?',
            [$passwordHash, $idUtilizador]
        );
    }

    public function pesquisar(string $texto, ?int $idLar, ?Perfil $perfil, ?bool $ativo): array
    {
        // No LIKE, % e _ têm um significado especial; com \ antes contam como texto normal.
        $procurar = '%' . addcslashes($texto, '%_\\') . '%';
        $sql = self::SELECT . ' WHERE (utilizador.nome LIKE ? OR utilizador.nome_utilizador LIKE ?)';
        $valores = [$procurar, $procurar];

        if ($idLar !== null) {
            $sql .= ' AND utilizador.id_lar = ?';
            $valores[] = $idLar;
        }
        if ($perfil !== null) {
            $sql .= ' AND utilizador.perfil = ?';
            $valores[] = $perfil->value;
        }
        if ($ativo !== null) {
            $sql .= ' AND utilizador.ativo = ?';
            $valores[] = (int) $ativo;
        }

        $utilizadores = [];
        foreach ($this->executar($sql . ' ORDER BY utilizador.nome', $valores)->fetchAll() as $linha) {
            $utilizadores[] = $this->criarUtilizador($linha);
        }
        return $utilizadores;
    }

    public function obterAdministradorAtivo(int $idLar): ?Utilizador
    {
        $linha = $this->executar(
            self::SELECT . ' WHERE utilizador.id_lar = ? AND utilizador.perfil = ? AND utilizador.ativo = TRUE',
            [$idLar, Perfil::ADMIN_LAR->value]
        )->fetch();

        return $linha ? $this->criarUtilizador($linha) : null;
    }

    public function inserir(Utilizador $utilizador): int
    {
        $this->executar(
            'INSERT INTO utilizador (id_lar, nome, nome_utilizador, email, password_hash, perfil, mudar_password)
             VALUES (?, ?, ?, ?, ?, ?, TRUE)',
            [
                $utilizador->idLar,
                $utilizador->nome,
                $utilizador->nomeUtilizador,
                $utilizador->email,
                $utilizador->passwordHash,
                $utilizador->perfil->value,
            ]
        );

        return (int) ConexaoBD::get()->lastInsertId();
    }

    public function atualizar(Utilizador $utilizador): void
    {
        $this->executar(
            'UPDATE utilizador SET nome = ?, email = ? WHERE id_utilizador = ?',
            [$utilizador->nome, $utilizador->email, $utilizador->idUtilizador]
        );
    }

    public function mudarEstado(int $idUtilizador, bool $ativo): void
    {
        $this->executar('UPDATE utilizador SET ativo = ? WHERE id_utilizador = ?', [(int) $ativo, $idUtilizador]);
    }

    /** Passa uma linha da tabela para um objeto Utilizador. */
    private function criarUtilizador(array $linha): Utilizador
    {
        $utilizador = new Utilizador();
        $utilizador->idUtilizador = $linha['id_utilizador'];
        $utilizador->idLar = $linha['id_lar'];
        $utilizador->nome = $linha['nome'];
        $utilizador->nomeUtilizador = $linha['nome_utilizador'];
        $utilizador->email = $linha['email'];
        $utilizador->passwordHash = $linha['password_hash'];
        $utilizador->perfil = Perfil::from($linha['perfil']);
        $utilizador->ativo = (bool) $linha['ativo'];
        $utilizador->mudarPassword = (bool) $linha['mudar_password'];
        $utilizador->ultimoLogin = $linha['ultimo_login'];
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
