<?php

namespace App\Auth\Exceptions;

use App\Exceptions\Http\ForbiddenException;

class InvalidVerificationLinkException extends ForbiddenException
{
    public function __construct()
    {
        parent::__construct(
            'INVALID_VERIFICATION_LINK',
            'Invalid verification link.'
        );
    }
}
