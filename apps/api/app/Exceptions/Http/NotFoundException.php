<?php

namespace App\Exceptions\Http;

class NotFoundException extends HttpException
{
    public function __construct(
        string $errorCode = 'NOT_FOUND',
        string $message = 'Not Found',
        ?array $errors = null,
        ?array $meta = null
    ) {
        parent::__construct($errorCode, $message, 404, $errors, $meta);
    }
}
