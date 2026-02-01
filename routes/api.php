<?php

use App\Http\Controllers\Auth\AccountController;
use App\Http\Controllers\Auth\EmailChangeController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\OAuthController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Auth Routes
|--------------------------------------------------------------------------
*/
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/login', [LoginController::class, 'login']);
Route::post('/password/reset', [PasswordResetController::class, 'send'])
    ->middleware('throttle:5,1');

/*
|--------------------------------------------------------------------------
| Signed Routes (Public but Secure)
|--------------------------------------------------------------------------
*/
Route::middleware('signed')->group(function () {
    Route::get('/password/reset', [PasswordResetController::class, 'reset'])
        ->name('password.reset');
    Route::get('/email/verification', [EmailVerificationController::class, 'verify'])
        ->name('email.verification');
    Route::get('/email/change', [EmailChangeController::class, 'confirm'])
        ->name('email.change');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [LogoutController::class, 'logout']);

    Route::post('/email/verification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:5,1');
    
    Route::post('/email/change', [EmailChangeController::class, 'send'])
        ->middleware('throttle:5,1');
});

/*
|--------------------------------------------------------------------------
| Authenticated & Signed Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'signed'])->group(function () {

});

/*
|--------------------------------------------------------------------------
| Authenticated & Verified Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::patch('/profile', [ProfileController::class, 'update']);
    Route::post('/password', [PasswordController::class, 'update']);
    Route::delete('/account', [AccountController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| OAuth Routes
|--------------------------------------------------------------------------
*/
Route::prefix('oauth')->group(function () {
    Route::get('/google/redirect', [OAuthController::class, 'redirectToGoogle']);
    Route::get('/google/callback', [OAuthController::class, 'handleGoogleCallback']);
});