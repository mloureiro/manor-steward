<?php

namespace App\Auth\Exceptions;

use App\Exceptions\Http\ForbiddenException;

class AccountDeactivatedException extends ForbiddenException
{
    public function __construct(string $email)
    {
        parent::__construct(
            errorCode: 'ACCOUNT_DEACTIVATED',
            message: 'Your account has been deactivated.',
            meta: ['email' => $email]
        );
    }
}
