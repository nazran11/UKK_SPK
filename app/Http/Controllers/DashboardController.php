<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\InputAspirasi;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Petugas;
use App\Models\Sarana;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function admin()
    {
        $summary = [
            'users' => Schema::hasTable('users') ? User::count() : 0,
            'siswa' => Schema::hasTable('siswa') ? Siswa::count() : 0,
            'petugas' => Schema::hasTable('admin') ? Petugas::count() : 0,
            'kategori' => Schema::hasTable('kategori') ? Kategori::count() : 0,
            'lokasi' => Schema::hasTable('lokasi') ? Lokasi::count() : 0,
            'sarana' => Schema::hasTable('sarana') ? Sarana::count() : 0,
            'pengaduan' => Schema::hasTable('input_aspirasi') ? InputAspirasi::count() : 0,
        ];

        $statusCounts = collect();
        $latestReports = collect();
        $categoryCounts = collect();
        $conditionCounts = collect();
        $monthlyReports = collect();

        if (Schema::hasTable('aspirasi')) {
            $statusCounts = Aspirasi::selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status')
                ->mapWithKeys(fn ($total, $status) => [strtolower((string) $status) => (int) $total]);
        }

        if (Schema::hasTable('input_aspirasi')) {
            $latestReports = InputAspirasi::with(['siswa', 'kategori', 'aspirasi'])
                ->latest()
                ->limit(5)
                ->get();

            $monthlyReports = InputAspirasi::query()
                ->whereNotNull('created_at')
                ->get(['created_at'])
                ->groupBy(fn ($report) => $report->created_at?->format('Y-m'))
                ->filter(fn ($reports, $period) => $period !== null)
                ->sortKeysDesc()
                ->take(12)
                ->sortKeys()
                ->map(fn ($reports, $period) => ['period' => $period, 'total' => (int) $reports->count()])
                ->values();

            $categoryCounts = InputAspirasi::with('kategori')
                ->get()
                ->groupBy(fn ($report) => $report->kategori->ket_kategori ?? 'Tanpa kategori')
                ->map(fn ($reports) => $reports->count())
                ->sortDesc()
                ->take(6);
        }

        if (Schema::hasTable('sarana')) {
            $conditionCounts = Sarana::selectRaw('kondisi, COUNT(*) as total')
                ->groupBy('kondisi')
                ->pluck('total', 'kondisi')
                ->map(fn ($total) => (int) $total);
        }

        return view('admin.dasbor', compact(
            'summary',
            'statusCounts',
            'latestReports',
            'categoryCounts',
            'conditionCounts',
            'monthlyReports'
        ));
    }

    public function petugas()
    {
        $user = Auth::user();
        $petugas = $user ? Petugas::where('id_user', $user->id_user)->first() : null;

        $counts = [
            'total' => 0,
            'baru' => 0,
            'diproses' => 0,
            'selesai' => 0,
        ];

        $latestReports = collect();

        if ($petugas && Schema::hasTable('aspirasi')) {
            $query = Aspirasi::where('idpetugas', $petugas->idpetugas);
            $counts['total'] = (clone $query)->count();
            $counts['baru'] = (clone $query)->whereIn('status', ['baru', 'ditugaskan'])->count();
            $counts['diproses'] = (clone $query)->whereIn('status', ['diproses', 'dikerjakan'])->count();
            $counts['selesai'] = (clone $query)->where('status', 'selesai')->count();

            $latestReports = $query->with(['inputAspirasi.siswa', 'inputAspirasi.kategori', 'kategori'])
                ->latest()
                ->limit(8)
                ->get();
        }

        return view('petugas.dasbor', compact('petugas', 'counts', 'latestReports'));
    }

    public function siswa()
    {
        $user = Auth::user();
        $siswa = $user ? Siswa::where('id_user', $user->id_user)->first() : null;

        $counts = [
            'total' => 0,
            'menunggu' => 0,
            'diproses' => 0,
            'selesai' => 0,
        ];
        $latestReports = collect();

        if ($siswa) {
            $allReports = InputAspirasi::with(['kategori', 'aspirasi'])
                ->where('nis', $siswa->nis)
                ->latest()
                ->get();

            $latestReports = $allReports->take(8);
            $counts['total'] = $allReports->count();

            foreach ($allReports as $report) {
                $status = strtolower((string) ($report->aspirasi->status ?? 'baru'));
                if (in_array($status, ['baru', 'menunggu', 'menunggu_verifikasi', 'menunggu_penugasan', 'ditugaskan'], true)) {
                    $counts['menunggu']++;
                } elseif (in_array($status, ['diproses', 'dikerjakan'], true)) {
                    $counts['diproses']++;
                } elseif ($status === 'selesai') {
                    $counts['selesai']++;
                }
            }
        }

        return view('siswa.dasbor', compact('siswa', 'counts', 'latestReports'));
    }
}
