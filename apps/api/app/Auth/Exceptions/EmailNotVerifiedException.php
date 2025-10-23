<?php

namespace App\Auth\Exceptions;

use App\Exceptions\Http\UnauthorizedException;

class EmailNotVerifiedException extends UnauthorizedException
{
    public function __construct(string $email)
    {
        parent::__construct(
            errorCode: 'EMAIL_NOT_VERIFIED',
            message: 'Please verify your email address before logging in.',
            meta: ['email' => $email]
        );
    }
}
