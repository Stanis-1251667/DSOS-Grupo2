<?php

declare(strict_types=1);

namespace App\Exception;

/** Dados inválidos ou regra de negócio não cumprida (lançada pela BLL). A mensagem é mostrada ao utilizador. */
class ValidacaoException extends \RuntimeException
{
}
