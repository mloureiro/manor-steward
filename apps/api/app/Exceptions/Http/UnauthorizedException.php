<?php

namespace App\Exceptions\Http;

class UnauthorizedException extends HttpException
{
    public function __construct(
        string $errorCode = 'UNAUTHORIZED',
        string $message = 'Unauthorized',
        ?array $errors = null,
        ?array $meta = null
    ) {
        parent::__construct($errorCode, $message, 401, $errors, $meta);
    }
}
