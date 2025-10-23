<?php

namespace App\Auth\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class LogoutAllController extends Controller
{
    /**
     * Revoke all authentication tokens.
     *
     * Logs out the user from all devices. Useful for security purposes
     * (e.g., lost phone, compromised credentials).
     *
     * @tags Authentication
     */
    public function __invoke(Request $request): JsonResponse
    {
        // Revoke all user tokens
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Logged out from all devices successfully.',
        ]);
    }
}
