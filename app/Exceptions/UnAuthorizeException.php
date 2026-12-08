<?php

namespace App\Exceptions;

class UnAuthorizeException extends BaseException
{

    public function __construct(string $message="Unathorized user", int $statusCode=401)
    {
        return parent::__construct($message, $statusCode);
    }
}
