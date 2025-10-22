<?php

namespace App\Auth\Controllers;

use App\Auth\Commands\RegisterUserCommand;
use App\Auth\Handlers\RegisterUserHandler;
use App\Auth\Requests\RegisterRequest;
use App\Enums\UserTypeEnum;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

class RegisterController extends Controller
{
    public function __construct(
        private RegisterUserHandler $handler
    ) {}

    public function __invoke(RegisterRequest $request): JsonResponse
    {
        $command = new RegisterUserCommand(
            email: $request->validated('email'),
            password: $request->validated('password'),
            type: UserTypeEnum::fromLabel($request->validated('type')),
        );

        $user = $this->handler->handle($command);

        return response()->json([
            'message' => 'Registration successful. Please check your email to verify your account.',
            'user' => $user->toApiArray(),
        ], 201);
    }
}
