<?php

namespace App\Http\Middleware;

use App\Helpers\LogHelper;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->ajax()
            || $request->expectsJson()
            || $request->header('Purpose') === 'prefetch'
            || $request->header('Sec-Fetch-Dest') === 'image'
            || $request->header('Sec-Fetch-Dest') === 'script'
            || $request->header('Sec-Fetch-Dest') === 'style') {
            return $response;
        }

        if (!$request->isMethod('GET') && !$request->isMethod('POST') && !$request->isMethod('PUT') && !$request->isMethod('PATCH') && !$request->isMethod('DELETE')) {
            return $response;
        }

        if (!$request->user()) {
            return $response;
        }

        $status = $response->getStatusCode();
        if ($status >= 400) {
            return $response;
        }

        $routeName = (string) ($request->route()?->getName() ?? '');
        if ($routeName === ''
            || $routeName === 'login'
            || str_starts_with($routeName, 'lampiran.')
            || (str_starts_with($routeName, 'chat.') && str_ends_with($routeName, '.messages'))) {
            return $response;
        }

        if (!$request->isMethod('GET') && in_array($routeName, ['login.process', 'logout'], true)) {
            return $response;
        }

        $subject = $request->isMethod('GET')
            ? $this->description($request)
            : $this->operationDescription($request);

        if ($subject !== null) {
            LogHelper::record($subject);
        }

        return $response;
    }

    private function description(Request $request): string
    {
        $role = ucfirst(strtolower((string) $request->user()->role));
        $routeName = (string) ($request->route()?->getName() ?? '');

        $map = [
            'admin.dashboard' => 'membuka halaman dashboard',
            'admin.pengaduan.daftar' => 'membuka daftar semua pengaduan',
            'admin.pengaduan.masuk' => 'membuka daftar pengaduan masuk',
            'admin.pengaduan.diproses' => 'membuka daftar pengaduan diproses',
            'admin.pengaduan.selesai' => 'membuka daftar pengaduan selesai',
            'admin.pengaduan.riwayat' => 'membuka riwayat pengaduan',
            'admin.pengaduan.show' => 'melihat detail pengaduan',
            'admin.transaksi.verify' => 'membuka halaman verifikasi pengaduan',
            'admin.transaksi.assignment' => 'membuka halaman penugasan petugas',
            'admin.transaksi.handling' => 'membuka pemantauan penanganan',
            'admin.transaksi.resolution' => 'membuka halaman penyelesaian pengaduan',
            'admin.audit.index' => 'membuka halaman audit log activity',
            'admin.reports.index' => 'membuka laporan pengaduan',
            'petugas.dashboard' => 'membuka halaman dashboard',
            'petugas.pengaduan.daftar' => 'membuka daftar tugas pengaduan',
            'petugas.pengaduan.show' => 'melihat detail tugas pengaduan',
            'petugas.penyelesaian.index' => 'membuka daftar penyelesaian pengaduan',
            'petugas.reports.index' => 'membuka laporan penanganan',
            'siswa.dashboard' => 'membuka halaman dashboard',
            'siswa.buat-pengaduan' => 'membuka form pengaduan',
            'siswa.pengaduan.daftar' => 'membuka daftar pengaduan saya',
            'siswa.pengaduan.riwayat' => 'membuka riwayat pengaduan saya',
            'siswa.pengaduan.show' => 'melihat detail pengaduan',
            'profil.edit' => 'membuka halaman profil',
            'chat.index' => 'membuka daftar percakapan',
        ];

        if (isset($map[$routeName])) {
            return $role . ' ' . $map[$routeName] . '.';
        }

        if (str_starts_with($routeName, 'admin.data-pengguna')) return $role . ' mengakses data pengguna.';
        if (str_starts_with($routeName, 'admin.data-siswa')) return $role . ' mengakses data siswa.';
        if (str_starts_with($routeName, 'admin.data-petugas')) return $role . ' mengakses data petugas.';
        if (str_starts_with($routeName, 'admin.kategori-sarana')) return $role . ' mengakses data kategori sarana.';
        if (str_starts_with($routeName, 'admin.lokasi')) return $role . ' mengakses data lokasi.';
        if (str_starts_with($routeName, 'admin.sarana')) return $role . ' mengakses data sarana/prasarana.';

        return $role . ' mengakses halaman aplikasi.';
    }

    private function operationDescription(Request $request): ?string
    {
        $role = ucfirst(strtolower((string) $request->user()->role));
        $routeName = (string) ($request->route()?->getName() ?? '');

        $map = [
            'admin.data-pengguna.store' => 'menambahkan data pengguna',
            'admin.data-pengguna.update' => 'memperbarui data pengguna',
            'admin.data-pengguna.destroy' => 'menghapus data pengguna',
            'admin.data-siswa.store' => 'menambahkan data siswa',
            'admin.data-siswa.update' => 'memperbarui data siswa',
            'admin.data-siswa.destroy' => 'menghapus data siswa',
            'admin.data-petugas.store' => 'menambahkan data petugas',
            'admin.data-petugas.update' => 'memperbarui data petugas',
            'admin.data-petugas.destroy' => 'menghapus data petugas',
            'admin.kategori-sarana.store' => 'menambahkan data kategori sarana',
            'admin.kategori-sarana.update' => 'memperbarui data kategori sarana',
            'admin.kategori-sarana.destroy' => 'menghapus data kategori sarana',
            'admin.lokasi.store' => 'menambahkan data lokasi',
            'admin.lokasi.update' => 'memperbarui data lokasi',
            'admin.lokasi.destroy' => 'menghapus data lokasi',
            'admin.sarana.store' => 'menambahkan data sarana',
            'admin.sarana.update' => 'memperbarui data sarana',
            'admin.sarana.destroy' => 'menghapus data sarana',
            'admin.transaksi.accept' => 'menerima dan memverifikasi pengaduan',
            'admin.transaksi.reject' => 'menolak pengaduan',
            'admin.transaksi.assign' => 'menugaskan petugas pada pengaduan',
            'admin.transaksi.progress' => 'memperbarui progres penanganan pengaduan',
            'admin.transaksi.complete' => 'menyelesaikan pengaduan',
            'siswa.pengaduan.store' => 'membuat pengaduan baru dan mengunggah lampiran',
            'petugas.pengaduan.progress' => 'memperbarui progres penanganan pengaduan',
            'petugas.penyelesaian.complete' => 'mengunggah dokumentasi dan menyelesaikan pengaduan',
            'profil.update' => 'memperbarui profil atau foto profil',
        ];

        return isset($map[$routeName]) ? $role . ' ' . $map[$routeName] . '.' : null;
    }
}
