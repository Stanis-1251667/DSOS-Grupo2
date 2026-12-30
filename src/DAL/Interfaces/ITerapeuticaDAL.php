<?php

declare(strict_types=1);

namespace App\DAL\Interfaces;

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
}
