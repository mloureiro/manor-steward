<?php

namespace App\Auth\Exceptions;

use App\Exceptions\Http\UnauthorizedException;

class InvalidCredentialsException extends UnauthorizedException
{
    public function __construct()
    {
        parent::__construct(
            errorCode: 'INVALID_CREDENTIALS',
            message: 'The provided credentials are incorrect.'
        );
    }
}
