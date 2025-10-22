<?php

namespace App\Auth\Controllers;

use App\Auth\Exceptions\EmailAlreadyVerifiedException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ResendVerificationController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            throw new EmailAlreadyVerifiedException($request->user()->email);
        }

        $request->user()->sendEmailVerificationNotification();

        return response()->json(['message' => 'Verification email sent. Please check your inbox.']);
    }
}
