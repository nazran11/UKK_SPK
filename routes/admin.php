<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaranaController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', CheckRole::class . ':admin'])
    ->get('/admin/dashboard', [DashboardController::class, 'admin'])
    ->name('admin.dashboard');

Route::middleware(['auth', CheckRole::class . ':admin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {
        Route::get('/pengaduan', [ComplaintController::class, 'index'])->name('pengaduan.daftar');
        Route::get('/pengaduan/masuk', [ComplaintController::class, 'incoming'])->name('pengaduan.masuk');
        Route::get('/pengaduan/diproses', [ComplaintController::class, 'processing'])->name('pengaduan.diproses');
        Route::get('/pengaduan/selesai', [ComplaintController::class, 'completed'])->name('pengaduan.selesai');
        Route::get('/pengaduan/riwayat', [ComplaintController::class, 'history'])->name('pengaduan.riwayat');
        Route::get('/pengaduan/{pengaduan}', [ComplaintController::class, 'show'])->name('pengaduan.show');

        Route::get('/transaksi/verifikasi', [TransactionController::class, 'verify'])->name('transaksi.verify');
        Route::post('/transaksi/verifikasi/{pengaduan}/terima', [TransactionController::class, 'accept'])->name('transaksi.accept');
        Route::post('/transaksi/verifikasi/{pengaduan}/tolak', [TransactionController::class, 'reject'])->name('transaksi.reject');
        Route::get('/transaksi/penugasan', [TransactionController::class, 'assignment'])->name('transaksi.assignment');
        Route::post('/transaksi/penugasan/{pengaduan}', [TransactionController::class, 'assign'])->name('transaksi.assign');
        Route::get('/transaksi/penanganan', [TransactionController::class, 'handling'])->name('transaksi.handling');
        Route::post('/transaksi/penanganan/{pengaduan}/progres', [TransactionController::class, 'progress'])->name('transaksi.progress');
        Route::get('/transaksi/penyelesaian', [TransactionController::class, 'resolution'])->name('transaksi.resolution');
        Route::post('/transaksi/penyelesaian/{pengaduan}', [TransactionController::class, 'complete'])->name('transaksi.complete');

        Route::get('/pengaduan/{pengaduan}/chat', [ChatController::class, 'reportChat'])->name('pengaduan.chat');
        Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit.index');

        Route::get('/laporan', [ReportController::class, 'admin'])->name('reports.index');
        Route::get('/laporan/penanganan', [ReportController::class, 'handlingReport'])->name('reports.handling');
        Route::get('/laporan/kinerja-petugas', [ReportController::class, 'performanceReport'])->name('reports.performance');
        Route::get('/laporan/kerusakan-sarana', [ReportController::class, 'damageReport'])->name('reports.damage');
        Route::get('/laporan/surat', [ExportController::class, 'cetakPengaduan'])->name('reports.surat');
        Route::get('/laporan/cetak', [ExportController::class, 'cetakPenanganan'])->name('reports.print');
        Route::get('/laporan/pdf/pengaduan', [ExportController::class, 'unduhPdfPengaduan'])->name('reports.pdf.pengaduan');
        Route::get('/laporan/csv/pengaduan', [ExportController::class, 'unduhCsvPengaduan'])->name('reports.csv.pengaduan');
        Route::get('/laporan/pdf/penanganan', [ExportController::class, 'unduhPdfPenanganan'])->name('reports.pdf.penanganan');
        Route::get('/laporan/csv/penanganan', [ExportController::class, 'unduhCsvPenanganan'])->name('reports.csv.penanganan');
        Route::get('/laporan/pdf/kinerja', [ExportController::class, 'unduhPdfKinerja'])->name('reports.pdf.kinerja');
        Route::get('/laporan/csv/kinerja', [ExportController::class, 'unduhCsvKinerja'])->name('reports.csv.kinerja');
        Route::get('/laporan/pdf/kerusakan', [ExportController::class, 'unduhPdfKerusakan'])->name('reports.pdf.kerusakan');
        Route::get('/laporan/csv/kerusakan', [ExportController::class, 'unduhCsvKerusakan'])->name('reports.csv.kerusakan');

        Route::resource('data-pengguna', UserController::class)
            ->parameters(['data-pengguna' => 'pengguna'])
            ->except(['show']);
        Route::patch('/data-pengguna/{pengguna}/status', [UserController::class, 'toggleStatus'])
            ->name('data-pengguna.status');

        Route::resource('data-siswa', SiswaController::class)
            ->parameters(['data-siswa' => 'siswa'])
            ->except(['show']);

        Route::resource('data-petugas', PetugasController::class)
            ->parameters(['data-petugas' => 'petuga'])
            ->except(['show']);

        Route::resource('kategori-sarana', KategoriController::class)
            ->parameters(['kategori-sarana' => 'kategori'])
            ->except(['show']);

        Route::resource('lokasi', LokasiController::class)
            ->parameters(['lokasi' => 'lokasi'])
            ->except(['show']);

        Route::resource('sarana', SaranaController::class)
            ->parameters(['sarana' => 'sarana'])
            ->except(['show']);
    });
