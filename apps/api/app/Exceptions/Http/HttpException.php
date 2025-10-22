<?php

namespace App\Exceptions\Http;

use Exception;

abstract class HttpException extends Exception
{
    public function __construct(
        protected string $errorCode,
        string $message,
        protected int $statusCode = 500,
        protected ?array $errors = null,
        protected ?array $meta = null
    ) {
        parent::__construct($message);
    }

    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getErrors(): ?array
    {
        return $this->errors;
    }

    public function getMeta(): ?array
    {
        return $this->meta;
    }
}
