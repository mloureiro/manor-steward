<?php

namespace App\Auth\Exceptions;

use App\Exceptions\Http\ForbiddenException;

class AccountSuspendedException extends ForbiddenException
{
    public function __construct(string $email)
    {
        parent::__construct(
            errorCode: 'ACCOUNT_SUSPENDED',
            message: 'Your account has been suspended. Please contact support.',
            meta: ['email' => $email]
        );
    }
}
