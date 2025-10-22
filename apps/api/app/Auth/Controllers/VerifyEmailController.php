<?php

namespace App\Auth\Controllers;

use App\Auth\Exceptions\EmailAlreadyVerifiedException;
use App\Auth\Exceptions\InvalidVerificationLinkException;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class VerifyEmailController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        // Get user from route parameter
        $user = User::findOrFail($request->route('id'));

        // Verify hash matches user email
        if (!hash_equals(sha1($user->email), (string) $request->route('hash'))) {
            throw new InvalidVerificationLinkException();
        }

        // Check if already verified
        if ($user->hasVerifiedEmail()) {
            throw new EmailAlreadyVerifiedException($user->email);
        }

        // Mark email as verified
        $user->markEmailAsVerified();

        return response()->json([
            'message' => 'Email verified successfully.',
            'user' => $user->toApiArray(),
        ]);
    }
}
