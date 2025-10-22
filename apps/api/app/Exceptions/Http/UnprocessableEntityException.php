<?php

namespace App\Exceptions\Http;

class UnprocessableEntityException extends HttpException
{
    public function __construct(
        string $errorCode = 'UNPROCESSABLE_ENTITY',
        string $message = 'Unprocessable Entity',
        ?array $errors = null,
        ?array $meta = null
    ) {
        parent::__construct($errorCode, $message, 422, $errors, $meta);
    }
}
