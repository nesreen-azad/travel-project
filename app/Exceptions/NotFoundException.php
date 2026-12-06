<?php

namespace App\Exceptions;

class NotFoundException extends BaseException
{
    public function __construct(string $message = 'Not found ', int $code = 404)
    {
        parent::__construct($message, $code);
    }
}
