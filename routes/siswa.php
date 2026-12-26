<?php

use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', CheckRole::class . ':siswa'])
    ->get('/siswa/dashboard', [DashboardController::class, 'siswa'])
    ->name('siswa.dashboard');

Route::middleware(['auth', CheckRole::class . ':siswa'])
    ->group(function () {
        Route::get('/siswa/buat', [ComplaintController::class, 'formPengaduanSiswa'])
            ->name('siswa.buat-pengaduan');

        Route::post('/siswa/pengaduan', [ComplaintController::class, 'studentStore'])
            ->name('siswa.pengaduan.store');

        Route::get('/siswa/pengaduan', [ComplaintController::class, 'studentIndex'])
            ->name('siswa.pengaduan.daftar');

        Route::get('/siswa/pengaduan/riwayat', [ComplaintController::class, 'studentHistory'])
            ->name('siswa.pengaduan.riwayat');

        Route::get('/siswa/pengaduan/{pengaduan}', [ComplaintController::class, 'studentShow'])
            ->name('siswa.pengaduan.show');
    });
