<?php

namespace App\Auth\Controllers;

use App\Auth\Requests\ForgotPasswordRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    /**
     * Send password reset link to user's email.
     *
     * Always returns success message to prevent email enumeration.
     * Rate limited to 3 attempts per email per hour.
     *
     * @tags Authentication
     */
    public function __invoke(ForgotPasswordRequest $request): JsonResponse
    {
        // Attempt to send password reset link
        // Password::sendResetLink() handles:
        // - Finding user by email
        // - Creating/replacing token in password_reset_tokens
        // - Sending reset email notification
        Password::sendResetLink(
            $request->only('email')
        );

        // Always return success message (prevents email enumeration)
        return response()->json([
            'message' => 'If your email is registered, you will receive a password reset link shortly.',
        ]);
    }
}
