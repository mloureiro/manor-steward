<?php

namespace App\Auth\Exceptions;

use App\Exceptions\Http\ConflictException;

class EmailAlreadyVerifiedException extends ConflictException
{
    public function __construct(string $email)
    {
        parent::__construct(
            'EMAIL_ALREADY_VERIFIED',
            'Email has already been verified.',
            null,
            ['email' => $email]
        );
    }
}
