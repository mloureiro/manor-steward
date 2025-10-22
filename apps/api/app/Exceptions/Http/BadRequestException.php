<?php

namespace App\Exceptions\Http;

class BadRequestException extends HttpException
{
    public function __construct(
        string $errorCode = 'BAD_REQUEST',
        string $message = 'Bad Request',
        ?array $errors = null,
        ?array $meta = null
    ) {
        parent::__construct($errorCode, $message, 400, $errors, $meta);
    }
}
