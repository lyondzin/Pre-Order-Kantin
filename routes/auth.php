<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailOtpController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginOtpController;

Route::middleware('guest')->group(function () {

    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');
    
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

   Route::post('login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('throttle:6,1');

Route::get('login/otp', [LoginOtpController::class, 'show'])->name('login.otp');
Route::post('login/otp', [LoginOtpController::class, 'verify'])
    ->middleware('throttle:10,1')->name('login.otp.verify');
Route::post('login/otp/resend', [LoginOtpController::class, 'resend'])
    ->middleware('throttle:3,1')->name('login.otp.resend');
Route::post('login/otp/cancel', [LoginOtpController::class, 'cancel'])->name('login.otp.cancel');

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    // Verifikasi email via OTP (menggantikan verifikasi link bawaan Breeze)
    Route::get('verify-email', [EmailOtpController::class, 'show'])
        ->name('verification.notice');

    Route::post('verify-email', [EmailOtpController::class, 'verify'])
        ->middleware('throttle:10,1')
        ->name('otp.verify');

    Route::post('email/verification-notification', [EmailOtpController::class, 'resend'])
        ->middleware('throttle:3,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});