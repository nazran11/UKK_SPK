<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\Petugas;
use App\Models\Sarana;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function cetakPengaduan(Request $request)
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'lokasi' => ['nullable', 'integer'],
            'kategori' => ['nullable', 'integer'],
            'status' => ['nullable', 'string'],
            'id' => ['nullable', 'integer'],
        ], [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih kecil dari tanggal mulai.',
        ]);

        $query = app(ReportController::class)->getFilteredPengaduanQuery($request);

        if ($request->filled('id')) {
            $query->whereKey($request->integer('id'));
        }

        $reports = $query->orderBy('created_at')->get();

        $data = $reports->map(function ($report) {
            $aspirasi = $report->aspirasi;
            [$statusKode, $statusLabel] = $this->statusInfo($aspirasi?->status);

            return (object) [
                'tanggal' => $report->created_at,
                'nomor_pengaduan' => $report->nomor_pengaduan ?: 'PGD-' . $report->idPelaporan,
                'nis' => $report->siswa->nis ?? '-',
                'siswa' => $report->siswa->nama ?? '-',
                'kelas' => $report->siswa->kelas ?? '-',
                'kategori' => $report->kategori->ket_kategori ?? '-',
                'lokasi' => $report->Lokasi,
                'ket' => $report->judul ?: $report->Ket,
                'feedback' => $aspirasi?->feedback ?: $aspirasi?->resolution_note,
                'petugas' => $aspirasi?->petugas?->nama,
                'status_kode' => $statusKode,
                'status_label' => $statusLabel,
            ];
        })->values();

        $total = $data->count();
        $selesai = $data->where('status_kode', 'selesai')->count();
        $proses = $data->where('status_kode', 'proses')->count();
        $baru = $data->where('status_kode', 'baru')->count();

        $ringkasan = [
            'total' => $total,
            'baru' => $baru,
            'proses' => $proses,
            'selesai' => $selesai,
            'persen' => $total ? round($selesai / $total * 100) : 0,
        ];

        $perKategori = $data->groupBy('kategori')->map(function ($group, $nama) {
            return (object) [
                'nama' => $nama,
                'jumlah' => $group->count(),
                'selesai' => $group->where('status_kode', 'selesai')->count(),
            ];
        })->sortByDesc('jumlah')->values();

        $sekarang = Carbon::now()->locale('id');
        $romawi = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $nomor = sprintf('%03d/LAP-SARPRAS/%s/%d', (int) $request->integer('no', 1), $romawi[$sekarang->month], $sekarang->year);

        $filter = [
            'dari' => $request->input('dari'),
            'sampai' => $request->input('sampai'),
            'kategori' => $request->input('kategori'),
            'status' => $request->input('status'),
            'lokasi' => $request->input('lokasi'),
            'id' => $request->input('id'),
        ];

        $user = $request->user();

        return view('admin.laporan.surat', [
            'sekolah' => [
                'induk' => 'SMK Teknologi Industri Pembangunan',
                'nama' => 'SMK TI Pembangunan Cimahi',
                'alamat' => 'Kota Cimahi, Jawa Barat',
                'kontak' => '',
                'kepsek' => '',
                'nip_kepsek' => '',
            ],
            'nomor' => $nomor,
            'tanggalSurat' => $sekarang->translatedFormat('j F Y'),
            'dicetak' => $sekarang->translatedFormat('j F Y, H.i') . ' WIB',
            'periodeTeks' => $this->periodeTeks($filter, $data),
            'filter' => $filter,
            'kategoriList' => Kategori::query()->select('idkategori as id', 'ket_kategori as nama')->orderBy('ket_kategori')->get(),
            'data' => $data,
            'ringkasan' => $ringkasan,
            'perKategori' => $perKategori,
            'penandatangan' => [
                'nama' => $user->nama ?: $user->username ?: '',
                'jabatan' => 'Admin Pengaduan Sarana',
            ],
        ]);
    }

    public function cetakPenanganan(Request $request)
    {
        $role = $request->user()?->role;
        abort_unless(in_array($role, ['admin', 'petugas'], true), 403);

        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'kategori' => ['nullable', 'integer'],
            'status' => ['nullable', 'string'],
            'petugas' => ['nullable', 'integer'],
        ], [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih kecil dari tanggal mulai.',
        ]);

        $query = app(ReportController::class)->getHandlingPengaduanQuery($request);

        if ($role === 'petugas') {
            $petugas = Petugas::where('id_user', $request->user()->id_user)->firstOrFail();
            $query->whereHas('aspirasi', fn ($aspirasi) => $aspirasi->where('idpetugas', $petugas->idpetugas));
        }

        $reports = $query->get();

        return view('petugas.laporan.cetak', [
            'reports' => $reports,
            'role' => $role,
            'tanggalCetak' => Carbon::now()->locale('id')->translatedFormat('j F Y, H.i') . ' WIB',
            'filter' => $request->only('dari', 'sampai', 'kategori', 'status', 'petugas'),
        ]);
    }

    public function unduhCsvPengaduan(Request $request): StreamedResponse
    {
        abort_unless($request->user()?->role === 'admin', 403);
        $this->validateExportDateRange($request);

        $reports = app(ReportController::class)->getFilteredPengaduanQuery($request)->get();
        $rows = $reports->map(function ($report) {
            $aspirasi = $report->aspirasi;
            return [
                $report->nomor_pengaduan ?: 'PGD-' . $report->idPelaporan,
                $report->siswa->nama ?? '-',
                $report->kategori->ket_kategori ?? '-',
                $report->Lokasi ?: '-',
                $report->judul ?: '-',
                $report->created_at?->format('d/m/Y') ?: '-',
                str_replace('_', ' ', ucfirst($aspirasi->status ?? 'baru')),
                $aspirasi->petugas->nama ?? '-',
                $aspirasi ? ($aspirasi->progress ?? 0) . '%' : '-',
                $aspirasi->completed_at?->format('d/m/Y H:i') ?: '-',
            ];
        })->all();

        return $this->csvResponse(
            'laporan_pengaduan_admin.csv',
            ['Nomor Pengaduan', 'Pelapor', 'Kategori', 'Lokasi', 'Judul', 'Tanggal', 'Status', 'Petugas', 'Progres', 'Tanggal Selesai'],
            $rows
        );
    }

    public function unduhPdfPengaduan(Request $request)
    {
        abort_unless($request->user()?->role === 'admin', 403);
        $this->validateExportDateRange($request);

        $reports = app(ReportController::class)->getFilteredPengaduanQuery($request)->get();
        $rows = $reports->map(function ($report) {
            $aspirasi = $report->aspirasi;
            return [
                $report->nomor_pengaduan ?: 'PGD-' . $report->idPelaporan,
                $report->siswa->nama ?? '-',
                $report->kategori->ket_kategori ?? '-',
                $report->Lokasi ?: '-',
                $report->created_at?->format('d/m/Y') ?: '-',
                str_replace('_', ' ', ucfirst($aspirasi->status ?? 'baru')),
            ];
        })->all();

        return $this->pdfResponse(
            'laporan_pengaduan_admin.pdf',
            'Laporan Pengaduan Sarana Sekolah',
            ['Nomor', 'Pelapor', 'Kategori', 'Lokasi', 'Tanggal', 'Status'],
            $rows,
            $this->periodText($request)
        );
    }

    public function unduhCsvPenanganan(Request $request): StreamedResponse
    {
        abort_unless($request->user()?->role === 'admin', 403);
        return $this->csvPenanganan($request, 'laporan_penanganan_admin.csv');
    }

    public function unduhPdfPenanganan(Request $request)
    {
        abort_unless($request->user()?->role === 'admin', 403);
        return $this->pdfPenanganan($request, 'laporan_penanganan_admin.pdf', 'Laporan Penanganan Pengaduan');
    }

    public function unduhCsvPenangananPetugas(Request $request): StreamedResponse
    {
        abort_unless($request->user()?->role === 'petugas', 403);
        return $this->csvPenanganan($request, 'laporan_penanganan_petugas.csv', true);
    }

    public function unduhPdfPenangananPetugas(Request $request)
    {
        abort_unless($request->user()?->role === 'petugas', 403);
        return $this->pdfPenanganan($request, 'laporan_penanganan_petugas.pdf', 'Laporan Penanganan Petugas', true);
    }

    public function unduhCsvKinerja(Request $request): StreamedResponse
    {
        abort_unless($request->user()?->role === 'admin', 403);
        [$columns, $rows] = $this->kinerjaData($request);
        return $this->csvResponse('laporan_kinerja_petugas.csv', $columns, $rows);
    }

    public function unduhPdfKinerja(Request $request)
    {
        abort_unless($request->user()?->role === 'admin', 403);
        [$columns, $rows] = $this->kinerjaData($request);
        return $this->pdfResponse('laporan_kinerja_petugas.pdf', 'Laporan Kinerja Petugas', $columns, $rows, $this->periodText($request));
    }

    public function unduhCsvKerusakan(Request $request): StreamedResponse
    {
        abort_unless($request->user()?->role === 'admin', 403);
        [$columns, $rows] = $this->kerusakanData($request);
        return $this->csvResponse('laporan_kerusakan_sarana.csv', $columns, $rows);
    }

    public function unduhPdfKerusakan(Request $request)
    {
        abort_unless($request->user()?->role === 'admin', 403);
        [$columns, $rows] = $this->kerusakanData($request);
        return $this->pdfResponse('laporan_kerusakan_sarana.pdf', 'Laporan Kerusakan Sarana', $columns, $rows, $this->periodText($request));
    }

    private function csvPenanganan(Request $request, string $fileName, bool $forPetugas = false): StreamedResponse
    {
        $this->validateExportDateRange($request);
        $query = app(ReportController::class)->getHandlingPengaduanQuery($request);

        if ($forPetugas) {
            $petugas = Petugas::where('id_user', $request->user()->id_user)->firstOrFail();
            $query->whereHas('aspirasi', fn ($aspirasi) => $aspirasi->where('idpetugas', $petugas->idpetugas));
        }

        $rows = $query->get()->map(function ($report) {
            $aspirasi = $report->aspirasi;
            return [
                $report->nomor_pengaduan ?: 'PGD-' . $report->idPelaporan,
                $report->siswa->nama ?? '-',
                $report->kategori->ket_kategori ?? '-',
                $report->Lokasi ?: '-',
                $report->created_at?->format('d/m/Y') ?: '-',
                str_replace('_', ' ', ucfirst($aspirasi->status ?? 'baru')),
                $aspirasi ? ($aspirasi->progress ?? 0) . '%' : '-',
                $aspirasi->completed_at?->format('d/m/Y H:i') ?: '-',
            ];
        })->all();

        return $this->csvResponse(
            $fileName,
            ['Nomor Pengaduan', 'Pelapor', 'Kategori', 'Lokasi', 'Tanggal Pengaduan', 'Status', 'Progres', 'Tanggal Selesai'],
            $rows
        );
    }

    private function pdfPenanganan(Request $request, string $fileName, string $title, bool $forPetugas = false)
    {
        $this->validateExportDateRange($request);
        $query = app(ReportController::class)->getHandlingPengaduanQuery($request);

        if ($forPetugas) {
            $petugas = Petugas::where('id_user', $request->user()->id_user)->firstOrFail();
            $query->whereHas('aspirasi', fn ($aspirasi) => $aspirasi->where('idpetugas', $petugas->idpetugas));
        }

        $reports = $query->get();
        $rows = $reports->map(function ($report) {
            $aspirasi = $report->aspirasi;
            return [
                $report->nomor_pengaduan ?: 'PGD-' . $report->idPelaporan,
                $report->siswa->nama ?? '-',
                $report->kategori->ket_kategori ?? '-',
                $report->Lokasi ?: '-',
                str_replace('_', ' ', ucfirst($aspirasi->status ?? 'baru')),
                $aspirasi ? ($aspirasi->progress ?? 0) . '%' : '-',
            ];
        })->all();

        return $this->pdfResponse(
            $fileName,
            $title,
            ['Nomor', 'Pelapor', 'Kategori', 'Lokasi', 'Status', 'Progres'],
            $rows,
            $this->periodText($request)
        );
    }

    private function kinerjaData(Request $request): array
    {
        $this->validateExportDateRange($request);
        $counts = Aspirasi::query()
            ->select('idpetugas')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as selesai")
            ->selectRaw("SUM(CASE WHEN status IN ('diproses', 'dikerjakan') THEN 1 ELSE 0 END) as proses")
            ->selectRaw("SUM(CASE WHEN status = 'ditugaskan' THEN 1 ELSE 0 END) as belum")
            ->whereNotNull('idpetugas')
            ->whereHas('inputAspirasi', function ($query) use ($request) {
                $query->when($request->filled('dari'), fn ($date) => $date->whereDate('created_at', '>=', $request->dari))
                    ->when($request->filled('sampai'), fn ($date) => $date->whereDate('created_at', '<=', $request->sampai));
            })
            ->groupBy('idpetugas')->get()->keyBy('idpetugas');

        $rows = Petugas::query()->orderBy('nama')->get()->map(function ($person) use ($counts) {
            $count = $counts->get($person->idpetugas);
            $total = (int) ($count->total ?? 0);
            $done = (int) ($count->selesai ?? 0);
            return [
                $person->nama,
                $total,
                (int) ($count->proses ?? 0),
                $done,
                (int) ($count->belum ?? 0),
                $total ? round($done / $total * 100) . '%' : '0%',
            ];
        })->all();

        return [['Nama Petugas', 'Ditugaskan', 'Sedang Diproses', 'Selesai', 'Belum Ditangani', 'Penyelesaian'], $rows];
    }

    private function kerusakanData(Request $request): array
    {
        $this->validateExportDateRange($request);
        $complaints = app(ReportController::class)->getDamageComplaints($request);
        $counts = $complaints->groupBy(fn ($report) => $report->id_Kategori . '|' . mb_strtolower(trim($report->Lokasi)))
            ->map(fn ($group) => $this->handlingStats($group));
        $assetCounts = $complaints->whereNotNull('id_sarana')->groupBy('id_sarana')
            ->map(fn ($group) => $this->handlingStats($group));

        $assets = Sarana::query()->with(['kategori', 'lokasi'])
            ->when($request->filled('kategori'), fn ($query) => $query->where('idkategori', $request->kategori))
            ->orderBy('nama_sarana')->get();

        $rows = $assets->map(function ($asset) use ($counts, $assetCounts) {
            $key = $asset->idkategori . '|' . mb_strtolower(trim($asset->lokasi->nama_lokasi ?? ''));
            $stat = $assetCounts->get($asset->id_sarana, $counts->get($key, ['total' => 0, 'baru' => 0, 'proses' => 0, 'selesai' => 0, 'belum' => 0]));
            $status = !$stat['total'] ? 'Belum ada laporan' : ($stat['baru'] ? 'Menunggu tindak lanjut' : ($stat['proses'] ? 'Dalam penanganan' : 'Selesai'));

            return [$asset->kode_sarana, $asset->nama_sarana, $asset->lokasi->nama_lokasi ?? '-', $asset->kategori->ket_kategori ?? '-', $stat['total'], $status];
        })->all();

        return [['Kode Sarana', 'Nama Sarana', 'Lokasi', 'Kategori', 'Pengaduan Terkait', 'Status Penanganan'], $rows];
    }

    private function csvResponse(string $fileName, array $columns, array $rows): StreamedResponse
    {
        $response = new StreamedResponse(function () use ($columns, $rows) {
            $stream = fopen('php://output', 'w');
            fprintf($stream, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($stream, $columns, ',', '"', '\\');
            foreach ($rows as $row) fputcsv($stream, $row, ',', '"', '\\');
            fclose($stream);
        });

        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $fileName . '"');
        return $response;
    }

    private function pdfResponse(string $fileName, string $title, array $columns, array $rows, string $period): mixed
    {
        $html = view('laporan.tabel-ekspor', compact('title', 'columns', 'rows', 'period'))->render();
        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }

    private function validateExportDateRange(Request $request): void
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], ['sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih kecil dari tanggal mulai.']);
    }

    private function periodText(Request $request): string
    {
        if ($request->filled('dari') && $request->filled('sampai')) return Carbon::parse($request->dari)->locale('id')->translatedFormat('j F Y') . ' s.d. ' . Carbon::parse($request->sampai)->locale('id')->translatedFormat('j F Y');
        if ($request->filled('dari')) return 'Sejak ' . Carbon::parse($request->dari)->locale('id')->translatedFormat('j F Y');
        if ($request->filled('sampai')) return 'Sampai ' . Carbon::parse($request->sampai)->locale('id')->translatedFormat('j F Y');
        return 'Seluruh periode';
    }

    private function handlingStats($reports): array
    {
        $states = $reports->map(fn ($report) => $report->aspirasi->status ?? 'baru');
        $total = $reports->count();
        $selesai = $states->filter(fn ($status) => $status === 'selesai')->count();
        $proses = $states->filter(fn ($status) => in_array($status, ['diproses', 'dikerjakan'], true))->count();
        $belum = $states->filter(fn ($status) => in_array($status, ['baru', 'menunggu_verifikasi', 'menunggu_penugasan', 'ditugaskan'], true))->count();

        return ['total' => $total, 'baru' => $total - $selesai - $proses - $belum, 'proses' => $proses, 'selesai' => $selesai, 'belum' => $belum];
    }

    private function statusInfo(?string $status): array
    {
        $status = strtolower((string) $status);

        if ($status === 'selesai') return ['selesai', 'Selesai'];
        if (in_array($status, ['ditugaskan', 'diproses', 'dikerjakan'], true)) return ['proses', 'Diproses'];
        return ['baru', $status === 'ditolak' ? 'Ditolak' : 'Baru'];
    }

    private function periodeTeks(array $filter, $data): string
    {
        $format = fn ($tanggal) => Carbon::parse($tanggal)->locale('id')->translatedFormat('j F Y');

        if ($filter['dari'] && $filter['sampai']) return $format($filter['dari']) . ' s.d. ' . $format($filter['sampai']);
        if ($filter['dari']) return 'sejak ' . $format($filter['dari']);
        if ($filter['sampai']) return 'sampai dengan ' . $format($filter['sampai']);

        $tanggal = $data->pluck('tanggal')->filter();
        if ($tanggal->isEmpty()) return 'seluruh periode';

        return $format($tanggal->min()) . ' s.d. ' . $format($tanggal->max());
    }
}
