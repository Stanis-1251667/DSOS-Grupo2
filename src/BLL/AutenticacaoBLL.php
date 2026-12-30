<?php

declare(strict_types=1);

namespace App\BLL;

use App\DAL\Interfaces\IUtilizadorDAL;
use App\DAL\UtilizadorDAL;
use App\Exception\AcessoRecusadoException;
use App\Exception\CamposInvalidosException;
use App\Exception\DataAccessException;
use App\Exception\ValidacaoException;
use App\Model\Utilizador;

/**
 * Regras do login (UC1.01) e da mudança da própria palavra-passe (UC1.02).
 */
final class AutenticacaoBLL
{
    private const MINIMO_CARACTERES = 8;
    private const MAXIMO_BYTES = 72; // o bcrypt ignora o que passar daqui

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

    /**
     * Diz porque é que uma sessão aberta tem de acabar, ou '' se puder continuar:
     * 'desativada' (a conta ou o lar) ou 'reposta' (um administrador repôs a palavra-passe).
     *
     * @param array $sessao o utilizador da sessão
     */
    public function motivoParaSair(array $sessao): string
    {
        try {
            $utilizador = $this->dal->obterPorId($sessao['id_utilizador']);
        } catch (DataAccessException) {
            return ''; // sem base de dados não se sabe; a página que abrir mostra o erro
        }
        if ($utilizador === null || !$utilizador->podeEntrar()) {
            return 'desativada';
        }
        // Sem isto, quem estivesse com a sessão aberta escolhia a palavra-passe nova sem saber a temporária.
        return $utilizador->mudarPassword && !$sessao['mudar_password'] ? 'reposta' : '';
    }

    /**
     * Muda a palavra-passe com os dados do formulário: password_atual, password_nova e password_repetida.
     * A atual só não é pedida a quem tem uma temporária, porque acabou de a escrever no login.
     */
    public function mudarPassword(int $idUtilizador, array $dados): void
    {
        $utilizador = $this->dal->obterPorId($idUtilizador);
        if ($utilizador === null) {
            throw new AcessoRecusadoException('A sua conta já não existe.');
        }

        $nova = $this->texto($dados, 'password_nova');
        $erros = [];
        if (!$utilizador->mudarPassword
            && !password_verify($this->texto($dados, 'password_atual'), $utilizador->passwordHash)) {
            $erros['password_atual'] = 'A palavra-passe atual não está certa.';
        }
        $erro = $this->validarNova($nova, $utilizador);
        if ($erro !== '') {
            $erros['password_nova'] = $erro;
        } elseif ($nova !== $this->texto($dados, 'password_repetida')) {
            $erros['password_repetida'] = 'As duas palavras-passe novas não são iguais.';
        }
        if ($erros !== []) {
            throw new CamposInvalidosException($erros);
        }

        $this->dal->mudarPassword($idUtilizador, password_hash($nova, PASSWORD_BCRYPT));
    }

    /** Devolve a mensagem de erro, ou '' se a palavra-passe servir. */
    private function validarNova(string $nova, Utilizador $utilizador): string
    {
        if (mb_strlen($nova) < self::MINIMO_CARACTERES) {
            return 'Use pelo menos ' . self::MINIMO_CARACTERES . ' caracteres.';
        }
        if (strlen($nova) > self::MAXIMO_BYTES) {
            return 'É demasiado longa.';
        }
        // \p{L} é qualquer letra, com ou sem acento.
        if (!preg_match('/\p{L}/u', $nova) || !preg_match('/[0-9]/', $nova)) {
            return 'Use letras e números.';
        }
        if (password_verify($nova, $utilizador->passwordHash)) {
            return 'Escolha uma diferente da que tem agora.';
        }
        return '';
    }

    /** Valor de um campo do formulário; '' se não vier ou não for texto. */
    private function texto(array $dados, string $campo): string
    {
        $valor = $dados[$campo] ?? '';
        return is_string($valor) ? $valor : '';
    }
}
