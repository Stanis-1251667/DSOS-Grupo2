<?php

declare(strict_types=1);

namespace App\Exception;

/** Formulário com campos errados. Guarda uma mensagem por campo, para o ecrã a mostrar junto dele. */
class CamposInvalidosException extends ValidacaoException
{
    private array $erros;

    /** @param array $erros nome do campo => o que corrigir */
    public function __construct(array $erros)
    {
        $this->erros = $erros;
        $total = count($erros);

        if ($total === 1) {
            parent::__construct('Há 1 campo com erros. Corrija-o e volte a guardar.');
        } else {
            parent::__construct("Há $total campos com erros. Corrija-os e volte a guardar.");
        }
    }

    public function getErros(): array
    {
        return $this->erros;
    }
}
