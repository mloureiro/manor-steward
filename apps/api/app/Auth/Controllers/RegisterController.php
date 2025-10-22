<?php

namespace App\Auth\Controllers;

use App\Auth\Requests\RegisterRequest;
use App\Enums\UserStatusEnum;
use App\Enums\UserTypeEnum;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function __invoke(RegisterRequest $request): JsonResponse
    {
        // Create user
        $user = User::create([
            'email' => $request->validated('email'),
            'password' => Hash::make($request->validated('password')),
            'type_id' => UserTypeEnum::fromLabel($request->validated('type')),
            'status_id' => UserStatusEnum::PENDING,
        ]);

        // Trigger verification email
        event(new Registered($user));

        return response()->json([
            'message' => 'Registration successful. Please check your email to verify your account.',
            'user' => $user->toApiArray(),
        ], 201);
    }
}
