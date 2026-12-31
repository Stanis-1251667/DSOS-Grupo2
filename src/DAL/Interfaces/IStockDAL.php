<?php

declare(strict_types=1);

namespace App\DAL\Interfaces;

use App\Model\DespesaMensal;
use App\Model\TomaSemStock;

interface IStockDAL
{
    public function listarPorUtente(int $idUtente): array;

    public function listarUtentes(int $idLar): array;

    public function listarMovimentos(int $idUtente, int $maximo): array;

    public function listarMedicamentos(int $idUtente): array;

    public function registarEntrada(int $idUtente, int $idMedicamento, float $quantidade, float $preco, int $idUtilizador): void;

    public function acertar(int $idStock, float $quantidadeContada, string $motivo, int $idUtilizador): void;

    public function definirMinimo(int $idStock, float $minimo): void;

    public function listarStockDoLar(int $idLar, string $texto): array;

    public function listarPorMedicamento(int $idLar, int $idMedicamento): array;

    public function listarAEncomendar(int $idLar): array;

    public function mudarEncomenda(int $idStock, bool $encomendado): void;

    public function obterQuantidade(int $idUtente, int $idMedicamento): float;

    public function descontar(int $idUtente, int $idMedicamento, float $quantidade, int $idToma, int $idUtilizador): bool;

    public function calcularDespesa(int $idUtente, string $mes): DespesaMensal;

    public function obterToma(int $idToma, int $idLar): ?TomaSemStock;

    public function obterTomaPendente(int $idTerapeutica, string $prevista, int $idLar): ?TomaSemStock;

    public function usarStock(TomaSemStock $toma, int $idUtenteQueCede, int $idUtilizador): bool;
}
