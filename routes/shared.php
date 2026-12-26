<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\LampiranController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->get('/lampiran/{path}', [LampiranController::class, 'tampilkan'])
    ->where('path', '.*')
    ->name('lampiran.show');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
});

Route::middleware('auth')->prefix('chat')->as('chat.')->group(function () {
    Route::get('/', [ChatController::class, 'index'])->name('index');
    Route::get('/{conversation}', [ChatController::class, 'show'])->name('show');
    Route::get('/{conversation}/messages', [ChatController::class, 'messages'])->name('messages');
    Route::post('/{conversation}/messages', [ChatController::class, 'send'])->name('send');
});
