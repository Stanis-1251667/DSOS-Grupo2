<?php

declare(strict_types=1);

namespace App\DAL;

use App\DAL\Interfaces\ILarDAL;
use App\Exception\DataAccessException;
use App\Model\Lar;
use PDOException;
use PDOStatement;

/**
 * Lê e grava os lares na base de dados.
 */
final class LarDAL implements ILarDAL
{
    private const SELECT = "SELECT lar.*,
                                   (SELECT GROUP_CONCAT(nome ORDER BY nome SEPARATOR ', ') FROM utilizador
                                     WHERE id_lar = lar.id_lar AND perfil = 'ADMIN_LAR' AND ativo = TRUE) AS administrador,
                                   (SELECT COUNT(*) FROM utilizador
                                     WHERE id_lar = lar.id_lar AND perfil = 'TECNICO' AND ativo = TRUE) AS total_tecnicos,
                                   (SELECT COUNT(*) FROM utente
                                     WHERE id_lar = lar.id_lar AND ativo = TRUE) AS total_utentes
                              FROM lar";

    public function pesquisar(string $texto, ?bool $ativo): array
    {
        // No LIKE, % e _ têm um significado especial; com \ antes contam como texto normal.
        $procurar = '%' . addcslashes($texto, '%_\\') . '%';
        $sql = self::SELECT . ' WHERE (lar.nome LIKE ? OR lar.localidade LIKE ?)';
        $valores = [$procurar, $procurar];

        if ($ativo !== null) {
            $sql .= ' AND lar.ativo = ?';
            $valores[] = (int) $ativo;
        }

        $lares = [];
        foreach ($this->executar($sql . ' ORDER BY lar.nome', $valores)->fetchAll() as $linha) {
            $lares[] = $this->criarLar($linha);
        }
        return $lares;
    }

    public function procurarPorId(int $idLar): ?Lar
    {
        $linha = $this->executar(self::SELECT . ' WHERE lar.id_lar = ?', [$idLar])->fetch();

        return $linha ? $this->criarLar($linha) : null;
    }

    public function procurarPorNome(string $nome): ?Lar
    {
        $linha = $this->executar(self::SELECT . ' WHERE lar.nome = ?', [$nome])->fetch();

        return $linha ? $this->criarLar($linha) : null;
    }

    public function inserir(Lar $lar): int
    {
        $this->executar(
            'INSERT INTO lar (nome, morada, codigo_postal, localidade, telefone, email) VALUES (?, ?, ?, ?, ?, ?)',
            [$lar->nome, $lar->morada, $lar->codigoPostal, $lar->localidade, $lar->telefone, $lar->email]
        );

        return (int) ConexaoBD::get()->lastInsertId();
    }

    public function atualizar(Lar $lar): void
    {
        $this->executar(
            'UPDATE lar
                SET nome = ?, morada = ?, codigo_postal = ?, localidade = ?, telefone = ?, email = ?
              WHERE id_lar = ?',
            [$lar->nome, $lar->morada, $lar->codigoPostal, $lar->localidade, $lar->telefone, $lar->email, $lar->idLar]
        );
    }

    public function mudarEstado(int $idLar, bool $ativo): void
    {
        $this->executar('UPDATE lar SET ativo = ? WHERE id_lar = ?', [(int) $ativo, $idLar]);
    }

    /** Passa uma linha da tabela para um objeto Lar. */
    private function criarLar(array $linha): Lar
    {
        $lar = new Lar();
        $lar->idLar = $linha['id_lar'];
        $lar->nome = $linha['nome'];
        $lar->morada = $linha['morada'];
        $lar->codigoPostal = $linha['codigo_postal'];
        $lar->localidade = $linha['localidade'];
        $lar->telefone = $linha['telefone'];
        $lar->email = $linha['email'];
        $lar->ativo = (bool) $linha['ativo'];
        $lar->administrador = $linha['administrador'];
        $lar->totalTecnicos = $linha['total_tecnicos'];
        $lar->totalUtentes = $linha['total_utentes'];

        return $lar;
    }

    /** Corre o SQL com prepared statements. O código da exceção é o do MySQL (1062 = valor repetido). */
    private function executar(string $sql, array $valores): PDOStatement
    {
        try {
            $comando = ConexaoBD::get()->prepare($sql);
            $comando->execute($valores);
            return $comando;
        } catch (PDOException $e) {
            throw new DataAccessException('Erro ao aceder aos lares.', $e->errorInfo[1] ?? 0, $e);
        }
    }
}
