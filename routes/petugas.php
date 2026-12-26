<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\TransactionController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', CheckRole::class . ':petugas'])
    ->get('/petugas/dashboard', [DashboardController::class, 'petugas'])
    ->name('petugas.dashboard');

Route::middleware(['auth', CheckRole::class . ':petugas'])
    ->prefix('petugas')
    ->as('petugas.')
    ->group(function () {
        Route::resource('data-siswa', SiswaController::class)
            ->parameters(['data-siswa' => 'siswa'])
            ->except(['show']);

        Route::get('/pengaduan', [TransactionController::class, 'handling'])->name('pengaduan.daftar');
        Route::get('/pengaduan/{pengaduan}', [TransactionController::class, 'petugasDetail'])->name('pengaduan.show');
        Route::post('/pengaduan/{pengaduan}/progres', [TransactionController::class, 'progress'])->name('pengaduan.progress');

        Route::get('/penyelesaian', [TransactionController::class, 'resolution'])->name('penyelesaian.index');
        Route::post('/penyelesaian/{pengaduan}', [TransactionController::class, 'complete'])->name('penyelesaian.complete');

        Route::get('/laporan', [ReportController::class, 'petugas'])->name('reports.index');
        Route::get('/laporan/cetak', [ExportController::class, 'cetakPenanganan'])->name('reports.print');
        Route::get('/laporan/pdf', [ExportController::class, 'unduhPdfPenangananPetugas'])->name('reports.pdf');
        Route::get('/laporan/csv', [ExportController::class, 'unduhCsvPenangananPetugas'])->name('reports.csv');
    });
