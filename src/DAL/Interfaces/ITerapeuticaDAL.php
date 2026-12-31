<?php

declare(strict_types=1);

namespace App\DAL\Interfaces;

use App\Model\Enums\EstadoTerapeutica;
use App\Model\OpcaoMedicamento;
use App\Model\Terapeutica;

interface ITerapeuticaDAL
{
    /** Utentes ativos do lar, no formato id => nome e quarto. */
    public function listarUtentes(int $idLar): array;

    /** @return OpcaoMedicamento[] medicamentos ativos, no formato id => medicamento */
    public function listarMedicamentos(): array;

    /** Diz se o utente já tem uma terapêutica ativa, e ainda dentro do prazo, com este medicamento. */
    public function existeAtiva(int $idUtente, int $idMedicamento): bool;

    /** Grava a terapêutica e os seus horários, ou nada se algum falhar. Devolve o id. */
    public function inserir(Terapeutica $terapeutica): int;

    /** @return Terapeutica[] terapêuticas de um utente ativo do lar: primeiro as ativas, no fim as terminadas */
    public function listarDoUtente(int $idUtente, int $idLar): array;

    /** Terapêutica de um utente ativo do lar; null se não existir. */
    public function obter(int $idTerapeutica, int $idLar): ?Terapeutica;

    /**
     * Grava as alterações e troca os horários. Não mexe nas tomas registadas.
     * Devolve false, sem mudar nada, se entretanto foi terminada.
     */
    public function alterar(Terapeutica $terapeutica): bool;

    /** Passa a terapêutica para $novo. Devolve false, sem mudar nada, se já não estava no estado que ela traz. */
    public function mudarEstado(Terapeutica $terapeutica, EstadoTerapeutica $novo, string $motivo, ?string $dataFim): bool;
}
