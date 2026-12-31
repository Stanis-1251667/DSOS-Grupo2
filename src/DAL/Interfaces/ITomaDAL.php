<?php

declare(strict_types=1);

namespace App\DAL\Interfaces;

use App\Model\TerapeuticaSos;
use App\Model\TomaPlano;

interface ITomaDAL
{
    /** @return TomaPlano[] tomas já registadas no dia (AAAA-MM-DD), incluindo as SOS */
    public function listarRegistadas(int $idLar, string $dia): array;

    /** @return TomaPlano[] tomas marcadas para o dia (AAAA-MM-DD) que ainda não foram registadas */
    public function listarPendentes(int $idLar, string $dia): array;

    /** @return TomaPlano[] tomas registadas de um utente do lar entre dois dias, das mais recentes para as mais antigas */
    public function listarHistorico(int $idUtente, int $idLar, string $de, string $ate): array;

    /** Toma já registada de um utente do lar; null se não existir. */
    public function obterRegistada(int $idToma, int $idLar): ?TomaPlano;

    /** Grava uma toma e devolve o id. A base de dados recusa a mesma toma duas vezes (código 1062). */
    public function inserir(TomaPlano $toma, int $idUtilizador): int;

    /** @return TerapeuticaSos[] terapêuticas SOS ativas hoje de um utente ativo do lar, com o id como chave */
    public function listarTerapeuticasSos(int $idLar, int $idUtente): array;

    /** @return string[] datas e horas das tomas SOS da terapêutica desde $desde */
    public function listarHorasSos(int $idTerapeutica, string $desde): array;

    /**
     * Corre $verificar e, se não lançar uma exceção, grava a toma SOS. Entretanto mais ninguém regista
     * uma toma da mesma terapêutica, para dois técnicos juntos não passarem o máximo.
     */
    public function inserirSos(TomaPlano $toma, int $idUtilizador, callable $verificar): int;

    /**
     * Marca a toma como validada e corre $descontar na mesma transação: ou ficam os dois feitos, ou nenhum.
     * Devolve false, sem mudar nada, se a toma já estava validada.
     */
    public function validar(int $idToma, int $idUtilizador, callable $descontar): bool;
}
