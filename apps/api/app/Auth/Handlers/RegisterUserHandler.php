<?php

namespace App\Auth\Handlers;

use App\Auth\Commands\RegisterUserCommand;
use App\Enums\UserStatusEnum;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Hash;

class RegisterUserHandler
{
    public function handle(RegisterUserCommand $command): User
    {
        // Create user
        $user = User::create([
            'email' => $command->email,
            'password' => Hash::make($command->password),
            'type_id' => $command->type,
            'status_id' => UserStatusEnum::PENDING,
        ]);

        // Trigger verification email (Laravel automatically sends via Registered event)
        event(new Registered($user));

        return $user;
    }
}
