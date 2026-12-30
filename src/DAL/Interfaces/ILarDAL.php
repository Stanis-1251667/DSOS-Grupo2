<?php

declare(strict_types=1);

namespace App\DAL\Interfaces;

use App\Model\Lar;

interface ILarDAL
{
    /**
     * Lares por ordem do nome.
     *
     * @param string    $texto parte do nome ou da localidade; '' para todos
     * @param bool|null $ativo null para ativos e desativados
     * @return Lar[]
     */
    public function pesquisar(string $texto, ?bool $ativo): array;

    public function procurarPorId(int $idLar): ?Lar;

    /** Não distingue maiúsculas nem acentos, tal como a chave única da tabela. */
    public function procurarPorNome(string $nome): ?Lar;

    /** Grava um lar novo e devolve o id. */
    public function inserir(Lar $lar): int;

    /** Atualiza os dados do lar. Não muda o estado. */
    public function atualizar(Lar $lar): void;

    public function mudarEstado(int $idLar, bool $ativo): void;
}
