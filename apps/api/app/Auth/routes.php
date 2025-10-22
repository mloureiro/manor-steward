<?php

use App\Auth\Controllers\RegisterController;
use App\Auth\Controllers\ResendVerificationController;
use App\Auth\Controllers\VerifyEmailController;
use Illuminate\Support\Facades\Route;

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
