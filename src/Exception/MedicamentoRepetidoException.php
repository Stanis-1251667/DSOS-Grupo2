<?php

declare(strict_types=1);

namespace App\Exception;

use App\Model\Medicamento;

/** Já existe um medicamento igual. Guarda-o, para o ecrã poder oferecer a reativação se estiver desativado. */
class MedicamentoRepetidoException extends ValidacaoException
{
    private Medicamento $existente;

    public function __construct(Medicamento $existente)
    {
        $this->existente = $existente;
        $estado = $existente->ativo ? '' : ' (desativado)';
        parent::__construct('Já existe o medicamento ' . $existente->descricao() . $estado . '. Não foi gravado.');
    }

    public function getExistente(): Medicamento
    {
        return $this->existente;
    }
}
