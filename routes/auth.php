<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/lupa-password', function () {
    return view('auth.lupa-kata-sandi');
})->name('password.request');

Route::post('/lupa-password', [AuthController::class, 'sendPasswordResetLink'])
    ->name('password.email');

Route::get('/reset-password/{token}', [AuthController::class, 'showPasswordResetForm'])
    ->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->name('password.update');

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
