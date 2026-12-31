<?php

declare(strict_types=1);

namespace App\DAL\Interfaces;

use App\Model\Importacao;

interface IImportacaoDAL
{
    /** O que se gravar a seguir só fica na base de dados depois de confirmar(). */
    public function iniciarTransacao(): void;

    public function confirmar(): void;

    /** Desfaz tudo o que foi gravado desde iniciarTransacao(). */
    public function cancelar(): void;

    /** Todas as importações, da mais recente para a mais antiga. */
    public function listar(): array;

    /** Grava uma importação nova e devolve o id. */
    public function registar(Importacao $importacao): int;

    public function atualizarTotais(Importacao $importacao): void;
}
