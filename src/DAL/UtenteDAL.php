<?php

declare(strict_types=1);

namespace App\DAL;

use App\DAL\Interfaces\IUtenteDAL;
use App\Exception\DataAccessException;
use App\Model\Utente;
use PDOException;
use PDOStatement;

/**
 * Lê e grava os utentes na base de dados.
 */
final class UtenteDAL implements IUtenteDAL
{
    private const SELECT = 'SELECT utente.*, lar.nome AS nome_lar
                              FROM utente
                              JOIN lar ON lar.id_lar = utente.id_lar';

    public function listarAtivos(?int $idLar): array
    {
        if ($idLar === null) {
            $comando = $this->executar(self::SELECT . ' WHERE utente.ativo = TRUE ORDER BY utente.nome', []);
        } else {
            $comando = $this->executar(
                self::SELECT . ' WHERE utente.ativo = TRUE AND utente.id_lar = ? ORDER BY utente.nome',
                [$idLar]
            );
        }

        $utentes = [];
        foreach ($comando->fetchAll() as $linha) {
            $utentes[] = $this->criarUtente($linha);
        }
        return $utentes;
    }

    public function procurarPorId(int $idUtente): ?Utente
    {
        $linha = $this->executar(self::SELECT . ' WHERE utente.id_utente = ?', [$idUtente])->fetch();

        return $linha ? $this->criarUtente($linha) : null;
    }

    public function procurarPorNumero(string $numeroUtente): ?Utente
    {
        $linha = $this->executar(self::SELECT . ' WHERE utente.numero_utente = ?', [$numeroUtente])->fetch();

        return $linha ? $this->criarUtente($linha) : null;
    }

    public function inserir(Utente $utente): int
    {
        $this->executar(
            'INSERT INTO utente (id_lar, nome, data_nascimento, numero_utente, quarto,
                                 contacto_emergencia_nome, contacto_emergencia_telefone, observacoes, data_entrada)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $utente->idLar,
                $utente->nome,
                $utente->dataNascimento,
                $utente->numeroUtente,
                $utente->quarto,
                $utente->contactoNome,
                $utente->contactoTelefone,
                $utente->observacoes,
                $utente->dataEntrada,
            ]
        );

        return (int) ConexaoBD::get()->lastInsertId();
    }

    public function atualizar(Utente $utente): void
    {
        $this->executar(
            'UPDATE utente
                SET nome = ?, data_nascimento = ?, numero_utente = ?, quarto = ?,
                    contacto_emergencia_nome = ?, contacto_emergencia_telefone = ?, observacoes = ?, data_entrada = ?
              WHERE id_utente = ?',
            [
                $utente->nome,
                $utente->dataNascimento,
                $utente->numeroUtente,
                $utente->quarto,
                $utente->contactoNome,
                $utente->contactoTelefone,
                $utente->observacoes,
                $utente->dataEntrada,
                $utente->idUtente,
            ]
        );
    }

    public function listarLaresAtivos(): array
    {
        $lares = [];
        foreach ($this->executar('SELECT id_lar, nome FROM lar WHERE ativo = TRUE ORDER BY nome', []) as $linha) {
            $lares[$linha['id_lar']] = $linha['nome'];
        }
        return $lares;
    }

    /** Passa uma linha da tabela para um objeto Utente. */
    private function criarUtente(array $linha): Utente
    {
        $utente = new Utente();
        $utente->idUtente = $linha['id_utente'];
        $utente->idLar = $linha['id_lar'];
        $utente->nome = $linha['nome'];
        $utente->dataNascimento = $linha['data_nascimento'];
        $utente->numeroUtente = $linha['numero_utente'];
        $utente->quarto = $linha['quarto'];
        $utente->contactoNome = $linha['contacto_emergencia_nome'];
        $utente->contactoTelefone = $linha['contacto_emergencia_telefone'];
        $utente->observacoes = $linha['observacoes'];
        $utente->dataEntrada = $linha['data_entrada'];
        $utente->ativo = (bool) $linha['ativo'];
        $utente->nomeLar = $linha['nome_lar'];

        return $utente;
    }

    /** Corre o SQL com prepared statements. O código da exceção é o do MySQL (1062 = valor repetido). */
    private function executar(string $sql, array $valores): PDOStatement
    {
        try {
            $comando = ConexaoBD::get()->prepare($sql);
            $comando->execute($valores);
            return $comando;
        } catch (PDOException $e) {
            throw new DataAccessException('Erro ao aceder aos utentes.', $e->errorInfo[1] ?? 0, $e);
        }
    }
}
