<?php

declare(strict_types=1);

namespace App\DAL\Interfaces;

use App\Model\TomaPlano;

interface ITomaDAL
{
    /** @return TomaPlano[] tomas já registadas no dia (AAAA-MM-DD), incluindo as SOS */
    public function listarRegistadas(int $idLar, string $dia): array;

    /** @return TomaPlano[] tomas marcadas para o dia (AAAA-MM-DD) que ainda não foram registadas */
    public function listarPendentes(int $idLar, string $dia): array;

    /** Toma já registada de um utente do lar; null se não existir. */
    public function obterRegistada(int $idToma, int $idLar): ?TomaPlano;

    /** Grava uma toma e devolve o id. A base de dados recusa a mesma toma duas vezes (código 1062). */
    public function inserir(TomaPlano $toma, int $idUtilizador): int;

    /**
     * Marca a toma como validada e corre $descontar na mesma transação: ou ficam os dois feitos, ou nenhum.
     * Devolve false, sem mudar nada, se a toma já estava validada.
     */
    public function validar(int $idToma, int $idUtilizador, callable $descontar): bool;
}
