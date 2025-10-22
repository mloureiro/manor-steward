<?php

namespace App\Exceptions\Http;

class ConflictException extends HttpException
{
    public function __construct(
        string $errorCode = 'CONFLICT',
        string $message = 'Conflict',
        ?array $errors = null,
        ?array $meta = null
    ) {
        parent::__construct($errorCode, $message, 409, $errors, $meta);
    }
}
