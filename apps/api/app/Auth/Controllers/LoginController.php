<?php

namespace App\Auth\Controllers;

use App\Auth\Exceptions\AccountDeactivatedException;
use App\Auth\Exceptions\AccountSuspendedException;
use App\Auth\Exceptions\EmailNotVerifiedException;
use App\Auth\Exceptions\InvalidCredentialsException;
use App\Auth\Requests\LoginRequest;
use App\Enums\UserStatusEnum;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Authenticate user and issue API token.
     *
     * Validates credentials, checks email verification and account status,
     * then issues a Sanctum token for API authentication.
     *
     * @tags Authentication
     */
    public function __invoke(LoginRequest $request): JsonResponse
    {
        // Find user by email
        $user = User::where('email', $request->validated('email'))->first();

        // Verify credentials
        if (!$user || !Hash::check($request->validated('password'), $user->password)) {
            throw new InvalidCredentialsException();
        }

        // Check email verification
        if (!$user->hasVerifiedEmail()) {
            throw new EmailNotVerifiedException($user->email);
        }

        // Check account status
        if ($user->status_id === UserStatusEnum::SUSPENDED) {
            throw new AccountSuspendedException($user->email);
        }

        if ($user->status_id === UserStatusEnum::DEACTIVATED) {
            throw new AccountDeactivatedException($user->email);
        }

        if ($user->status_id !== UserStatusEnum::ACTIVE) {
            throw new InvalidCredentialsException();
        }

        // Create token with expiration
        $tokenName = 'auth-token';
        $expiresAt = $request->validated('remember', false)
            ? now()->addDays(30)
            : now()->addHours(2);

        $token = $user->createToken($tokenName, ['*'], $expiresAt);

        return response()->json([
            'message' => 'Login successful.',
            'token' => $token->plainTextToken,
            'user' => $user->toApiArray(),
        ]);
    }
}
