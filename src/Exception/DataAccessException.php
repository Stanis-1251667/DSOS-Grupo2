<?php

declare(strict_types=1);

namespace App\Exception;

/** Erro ao aceder à base de dados (lançada pela DAL). */
class DataAccessException extends \RuntimeException
{
}
