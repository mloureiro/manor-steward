<?php

use App\Auth\Controllers\ForgotPasswordController;
use App\Auth\Controllers\LoginController;
use App\Auth\Controllers\LogoutAllController;
use App\Auth\Controllers\LogoutController;
use App\Auth\Controllers\RegisterController;
use App\Auth\Controllers\ResendVerificationController;
use App\Auth\Controllers\ResetPasswordController;
use App\Auth\Controllers\VerifyEmailController;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

// Rate limiting for forgot-password endpoint
RateLimiter::for('forgot-password', function (Request $request) {
    return Limit::perHour(3)->by($request->input('email'));
});

// Registration
Route::post('/auth/register', RegisterController::class)
    ->middleware('throttle:5,60'); // 5 attempts per hour

// Email verification
Route::get('/auth/verify-email/{id}/{hash}', VerifyEmailController::class)
    ->middleware('signed')
    ->name('verification.verify');

// Resend verification email
Route::post('/auth/resend-verification', ResendVerificationController::class)
    ->middleware(['auth:sanctum', 'throttle:3,60'])
    ->name('verification.send');

// Login
Route::post('/auth/login', LoginController::class)
    ->middleware('throttle:5,60'); // 5 attempts per hour

// Forgot password
Route::post('/auth/forgot-password', ForgotPasswordController::class)
    ->middleware('throttle:forgot-password'); // 3 attempts per email per hour

// Reset password
Route::post('/auth/reset-password', ResetPasswordController::class);

// Logout (current device)
Route::post('/auth/logout', LogoutController::class)
    ->middleware('auth:sanctum');

// Logout all devices
Route::post('/auth/logout-all', LogoutAllController::class)
    ->middleware('auth:sanctum');
