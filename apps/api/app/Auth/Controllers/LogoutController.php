<?php

namespace App\Auth\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class LogoutController extends Controller
{
    /**
     * Revoke current authentication token.
     *
     * Logs out the user from the current device only. Other active
     * sessions (tokens) remain valid.
     *
     * @tags Authentication
     */
    public function __invoke(Request $request): JsonResponse
    {
        // Revoke current token only
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }
}
