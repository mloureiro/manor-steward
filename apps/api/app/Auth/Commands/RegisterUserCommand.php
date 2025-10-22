<?php

namespace App\Auth\Commands;

use App\Enums\UserTypeEnum;

class RegisterUserCommand
{
    public function __construct(
        public readonly string $email,
        public readonly string $password,
        public readonly UserTypeEnum $type,
    ) {}
}
