<?php

namespace App\Auth\Exceptions;

use App\Exceptions\Http\BadRequestException;

class InvalidResetTokenException extends BadRequestException
{
    public function __construct()
    {
        parent::__construct(
            errorCode: 'INVALID_RESET_TOKEN',
            message: 'This password reset token is invalid or has expired.'
        );
    }
}
