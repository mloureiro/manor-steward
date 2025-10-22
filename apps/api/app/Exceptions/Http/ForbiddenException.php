<?php

namespace App\Exceptions\Http;

class ForbiddenException extends HttpException
{
    public function __construct(
        string $errorCode = 'FORBIDDEN',
        string $message = 'Forbidden',
        ?array $errors = null,
        ?array $meta = null
    ) {
        parent::__construct($errorCode, $message, 403, $errors, $meta);
    }
}
