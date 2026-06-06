<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordController;

Route::prefix('auth')->group(function () {
    Route::post('/verification-code', [AuthController::class, 'sendVerificationCode']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/password/forgot', [PasswordController::class, 'forgotPassword']);
    Route::post('/password/reset', [PasswordController::class, 'resetPassword']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'userInfo']);
        Route::put('/password', [PasswordController::class, 'changePassword']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});
