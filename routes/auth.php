<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\ForgotPasswordOtpController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\RegisterOtpController;
use App\Http\Controllers\Auth\ResetPasswordOtpController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store'])
        ->middleware('throttle:15,1');

    Route::get('register/verify', [RegisterOtpController::class, 'create'])
        ->name('register.verify.create');

    Route::post('register/verify', [RegisterOtpController::class, 'verify'])
        ->middleware('throttle:30,1')
        ->name('register.verify.store');

    Route::post('register/resend-otp', [RegisterOtpController::class, 'resend'])
        ->middleware('throttle:10,1')
        ->name('register.resend');

    // Realtime username availability (AJAX) for the register form.
    Route::get('username/check', [RegisteredUserController::class, 'checkUsername'])
        ->name('username.check')
        ->middleware('throttle:60,1');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:30,1');

    Route::get('forgot-password', [ForgotPasswordOtpController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [ForgotPasswordOtpController::class, 'sendOtp'])
        ->middleware('throttle:10,1')
        ->name('password.email');

    Route::get('reset-password', [ResetPasswordOtpController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [ResetPasswordOtpController::class, 'store'])
        ->middleware('throttle:15,1')
        ->name('password.store');

    Route::post('forgot-password/resend-otp', [ForgotPasswordOtpController::class, 'resend'])
        ->middleware('throttle:10,1')
        ->name('password.resend');
});

Route::middleware('auth')->group(function () {
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
