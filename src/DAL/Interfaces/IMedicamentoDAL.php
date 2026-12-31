<?php

declare(strict_types=1);

namespace App\DAL\Interfaces;

use App\Model\Enums\Forma;
use App\Model\Enums\ViaToma;
use App\Model\Medicamento;

interface IMedicamentoDAL
{
    /**
     * Medicamentos com o texto no nome ou no princípio ativo. Um filtro a null não conta.
     * $ativo: true para os ativos, false para os desativados.
     */
    public function pesquisar(string $texto, ?ViaToma $via, ?Forma $forma, ?bool $ativo): array;

    public function procurarPorId(int $idMedicamento): ?Medicamento;

    /** Procura um medicamento com o mesmo nome, marca, dose, via de toma e forma, sem contar com o próprio. */
    public function procurarIgual(Medicamento $medicamento): ?Medicamento;

    /** Em quantas terapêuticas está o medicamento, seja qual for o estado delas. */
    public function contarTerapeuticas(int $idMedicamento): int;

    public function contarTerapeuticasAtivas(int $idMedicamento): int;

    /** Grava um medicamento novo e devolve o id. */
    public function inserir(Medicamento $medicamento): int;

    public function atualizar(Medicamento $medicamento): void;

    /** Desativa ou reativa um medicamento. */
    public function mudarEstado(int $idMedicamento, bool $ativo): void;
}
