<?php

declare(strict_types=1);

namespace App\BLL;

use App\DAL\Interfaces\IUtilizadorDAL;
use App\DAL\UtilizadorDAL;
use App\Exception\ValidacaoException;
use App\Model\Utilizador;

/**
 * Regras do login (UC1.01).
 */
final class AutenticacaoBLL
{
    private IUtilizadorDAL $dal;

    public function __construct()
    {
        $this->dal = new UtilizadorDAL();
    }

    /** Devolve a conta, ou lança uma ValidacaoException com a mensagem para o utilizador. */
    public function autenticar(string $nomeUtilizador, string $password): Utilizador
    {
        $utilizador = $this->dal->obterPorNomeUtilizador($nomeUtilizador);

        // A mensagem é igual nos dois casos, para não revelar que contas existem.
        if ($utilizador === null || !password_verify($password, $utilizador->passwordHash)) {
            throw new ValidacaoException('Nome de utilizador ou palavra-passe incorretos.');
        }
        // Só depois da palavra-passe, para que só o dono saiba que a conta está desativada.
        if (!$utilizador->podeEntrar()) {
            throw new ValidacaoException('Esta conta está desativada. Fale com o administrador.');
        }

        $this->dal->registarUltimoLogin($utilizador->idUtilizador);
        return $utilizador;
    }
}
