<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;

class GenericException extends Exception
{
    public function __construct(string $message = 'Ocorreu um erro ao processar a solicitação.')
    {
        parent::__construct($message, 400);
    }
}
