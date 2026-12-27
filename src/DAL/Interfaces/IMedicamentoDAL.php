<?php

declare(strict_types=1);

namespace App\DAL\Interfaces;

use App\Model\Medicamento;

interface IMedicamentoDAL
{
    public function listarAtivos(): array;

    public function procurarPorId(int $idMedicamento): ?Medicamento;

    /** Procura um medicamento com o mesmo nome, marca, dose, via de toma e forma, sem contar com o próprio. */
    public function procurarIgual(Medicamento $medicamento): ?Medicamento;

    /** Em quantas terapêuticas está o medicamento, seja qual for o estado delas. */
    public function contarTerapeuticas(int $idMedicamento): int;

    /** Grava um medicamento novo e devolve o id. */
    public function inserir(Medicamento $medicamento): int;

    public function atualizar(Medicamento $medicamento): void;
}
