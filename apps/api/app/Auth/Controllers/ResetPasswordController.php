<?php

namespace App\Auth\Controllers;

use App\Auth\Exceptions\InvalidResetTokenException;
use App\Auth\Requests\ResetPasswordRequest;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class ResetPasswordController extends Controller
{
    /**
     * Reset user password with valid token.
     *
     * Validates token, updates password, deletes token, and fires PasswordReset event.
     *
     * @tags Authentication
     */
    public function __invoke(ResetPasswordRequest $request): JsonResponse
    {
        // Attempt to reset password
        // Password::reset() handles:
        // - Validating token
        // - Checking expiration
        // - Finding user
        // - Deleting token after successful reset
        $status = Password::reset(
            $request->only('email', 'password', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        // Check if reset was successful
        if ($status !== Password::PASSWORD_RESET) {
            throw new InvalidResetTokenException();
        }

        return response()->json([
            'message' => 'Password reset successfully. You can now log in with your new password.',
        ]);
    }
}
