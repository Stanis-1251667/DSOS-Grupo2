<?php

declare(strict_types=1);

namespace App\DAL\Interfaces;

use App\Model\Enums\Perfil;
use App\Model\Utilizador;

interface IUtilizadorDAL
{
    /** Devolve a conta com o nome e o estado do lar, ou null se não existir. */
    public function obterPorNomeUtilizador(string $nomeUtilizador): ?Utilizador;

    public function obterPorId(int $idUtilizador): ?Utilizador;

    /** Guarda a data e hora atuais como último login. */
    public function registarUltimoLogin(int $idUtilizador): void;

    /** Grava a palavra-passe escolhida pela pessoa, que deixa de ser temporária. */
    public function mudarPassword(int $idUtilizador, string $passwordHash): void;

    /** Grava uma palavra-passe temporária, que a pessoa tem de mudar no próximo login. */
    public function reporPassword(int $idUtilizador, string $passwordHash): void;

    /**
     * Contas por ordem do nome. Um filtro a null não conta.
     *
     * @param string $texto parte do nome ou do nome de utilizador; '' para todas
     * @return Utilizador[]
     */
    public function pesquisar(string $texto, ?int $idLar, ?Perfil $perfil, ?bool $ativo): array;

    /** Devolve null se o lar não tiver nenhum administrador ativo. */
    public function obterAdministradorAtivo(int $idLar): ?Utilizador;

    /** Grava uma conta nova, ativa e com palavra-passe temporária, e devolve o id. */
    public function inserir(Utilizador $utilizador): int;

    /** Atualiza o nome e o email. */
    public function atualizar(Utilizador $utilizador): void;

    public function mudarEstado(int $idUtilizador, bool $ativo): void;
}
