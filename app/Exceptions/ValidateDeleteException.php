<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;

class ValidateDeleteException extends Exception
{
    public function __construct(string $message = 'O registro possui dependentes e não pode ser excluído.')
    {
        parent::__construct($message, 409);
    }
}
