<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Aspirasi;
use App\Models\InputAspirasi;
use App\Models\Lokasi;
use App\Models\Petugas;
use App\Models\Sarana;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ReportController extends Controller
{
    public function admin(Request $request)
    {
        $this->validateDateRange($request);
        $perPage = $this->perPage($request);
        $filteredReports = $this->getFilteredPengaduanQuery($request);
        $allReports = (clone $filteredReports)->get();
        $reports = $filteredReports->paginate($perPage)->withQueryString();
        $categories = Kategori::orderBy('ket_kategori')->get();
        $locations = Lokasi::where('status', 'aktif')->orderBy('nama_lokasi')->get(['id_lokasi', 'nama_lokasi']);
        $stats = $this->buildStats($allReports);

        return view('admin.laporan.pengaduan', compact('reports', 'categories', 'locations', 'stats'));
    }

    public function petugas(Request $request)
    {
        $this->validateDateRange($request);
        $petugas = Petugas::where('id_user', $request->user()->id_user)->firstOrFail();
        $perPage = $this->perPage($request);
        $filteredReports = $this->getFilteredPengaduanQuery($request)
            ->whereHas('aspirasi', fn ($query) => $query->where('idpetugas', $petugas->idpetugas));
        $allReports = (clone $filteredReports)->get();
        $reports = $filteredReports->paginate($perPage)->withQueryString();
        $categories = Kategori::orderBy('ket_kategori')->get();
        $stats = $this->buildStats($allReports);

        return view('petugas.laporan.pengaduan', compact('reports', 'categories', 'stats'));
    }

    public function handlingReport(Request $request)
    {
        $this->validateDateRange($request);
        $allReports = $this->getHandlingPengaduanQuery($request)->get();
        $reports = $this->getHandlingPengaduanQuery($request)->paginate($this->perPage($request))->withQueryString();

        $rows = $reports->getCollection()->map(fn ($report) => [
            'nomor' => $report->nomor_pengaduan ?: 'PGD-' . $report->idPelaporan,
            'tanggal' => $report->created_at?->format('d/m/Y'),
            'siswa' => $report->siswa->nama ?? '-',
            'kategori' => $report->kategori->ket_kategori ?? '-',
            'lokasi' => $report->Lokasi,
            'petugas' => $report->aspirasi->petugas->nama ?? '-',
            'status' => $this->statusLabel($report->aspirasi->status ?? 'baru'),
            'progres' => ($report->aspirasi->progress ?? 0) . '%',
            'feedback' => $report->aspirasi->feedback ?? $report->aspirasi->progress_note ?? '-',
            'selesai' => $report->aspirasi->completed_at?->format('d/m/Y H:i') ?? '-',
            'printUrl' => route('admin.reports.surat', ['id' => $report->idPelaporan]),
        ])->all();

        $handlingStats = $this->handlingStats($allReports);
        $stats = [
            ['label' => 'Total Ditangani', 'value' => $handlingStats['total']],
            ['label' => 'Sedang Diproses', 'value' => $handlingStats['proses']],
            ['label' => 'Selesai', 'value' => $handlingStats['selesai']],
            ['label' => 'Belum Ditangani', 'value' => $handlingStats['belum']],
        ];
        $petugasOptions = Petugas::query()->orderBy('nama')->get(['idpetugas', 'nama']);

        return view('admin.laporan.ringkasan', [
            'reportTitle' => 'Laporan Penanganan Pengaduan',
            'reportDescription' => 'Rekap penugasan, progres, dan penyelesaian pengaduan.',
            'filterAction' => route('admin.reports.handling'),
            'filterFields' => [
                ['name' => 'dari', 'label' => 'Dari', 'type' => 'date'],
                ['name' => 'sampai', 'label' => 'Sampai', 'type' => 'date'],
                ['name' => 'petugas', 'label' => 'Petugas', 'type' => 'select', 'options' => $petugasOptions->map(fn ($person) => ['value' => $person->idpetugas, 'label' => $person->nama])->all()],
                ['name' => 'status', 'label' => 'Status penanganan', 'type' => 'select', 'options' => $this->statusOptions()],
            ],
            'rows' => $rows,
            'paginator' => $reports,
            'columns' => [
                ['key' => 'nomor', 'label' => 'Nomor Pengaduan'], ['key' => 'tanggal', 'label' => 'Tanggal'],
                ['key' => 'siswa', 'label' => 'Siswa'], ['key' => 'kategori', 'label' => 'Kategori'],
                ['key' => 'lokasi', 'label' => 'Lokasi'], ['key' => 'petugas', 'label' => 'Petugas'],
                ['key' => 'status', 'label' => 'Status'], ['key' => 'progres', 'label' => 'Progres'],
                ['key' => 'feedback', 'label' => 'Catatan Penanganan'], ['key' => 'selesai', 'label' => 'Tanggal Selesai'],
                ['key' => 'printUrl', 'label' => 'Aksi'],
            ],
            'stats' => $stats,
        ]);
    }

    public function performanceReport(Request $request)
    {
        $this->validateDateRange($request);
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
            ->groupBy('idpetugas')
            ->get()
            ->keyBy('idpetugas');

        $staff = Petugas::query()->orderBy('nama')->get(['idpetugas', 'nama']);
        $rows = $staff->map(function ($person) use ($counts) {
            $count = $counts->get($person->idpetugas);
            $total = (int) ($count->total ?? 0);
            $done = (int) ($count->selesai ?? 0);

            return [
                'petugas' => $person->nama,
                'total' => $total,
                'proses' => (int) ($count->proses ?? 0),
                'selesai' => $done,
                'belum' => (int) ($count->belum ?? 0),
                'persen' => $total ? round($done / $total * 100) . '%' : '0%',
            ];
        })->all();

        $sum = collect($rows);
        $perPage = $this->perPage($request);
        $page = max(1, (int) $request->integer('page', 1));
        $paginator = new LengthAwarePaginator(
            array_slice($rows, ($page - 1) * $perPage, $perPage),
            count($rows),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
        $rows = $paginator->items();
        return view('admin.laporan.ringkasan', [
            'reportTitle' => 'Laporan Kinerja Petugas',
            'reportDescription' => 'Perhitungan berdasarkan pengaduan yang benar-benar ditugaskan.',
            'filterAction' => route('admin.reports.performance'),
            'filterFields' => [['name' => 'dari', 'label' => 'Dari', 'type' => 'date'], ['name' => 'sampai', 'label' => 'Sampai', 'type' => 'date']],
            'rows' => $rows,
            'columns' => [
                ['key' => 'petugas', 'label' => 'Nama Petugas'], ['key' => 'total', 'label' => 'Ditugaskan'],
                ['key' => 'proses', 'label' => 'Sedang Diproses'], ['key' => 'selesai', 'label' => 'Selesai'],
                ['key' => 'belum', 'label' => 'Belum Ditangani'], ['key' => 'persen', 'label' => 'Penyelesaian'],
            ],
            'paginator' => $paginator,
            'stats' => [
                ['label' => 'Petugas', 'value' => $paginator->total()],
                ['label' => 'Ditugaskan', 'value' => $sum->sum('total')],
                ['label' => 'Diproses', 'value' => $sum->sum('proses')],
                ['label' => 'Selesai', 'value' => $sum->sum('selesai')],
            ],
        ]);
    }

    public function damageReport(Request $request)
    {
        $this->validateDateRange($request);
        $complaints = InputAspirasi::query()
            ->with('aspirasi')
            ->when($request->filled('dari'), fn ($query) => $query->whereDate('created_at', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($query) => $query->whereDate('created_at', '<=', $request->sampai))
            ->when($request->filled('kategori'), fn ($query) => $query->where('id_Kategori', $request->kategori))
            ->get();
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

            return [
                'kode' => $asset->kode_sarana,
                'sarana' => $asset->nama_sarana,
                'lokasi' => $asset->lokasi->nama_lokasi ?? '-',
                'kategori' => $asset->kategori->ket_kategori ?? '-',
                'jumlah' => $stat['total'],
                'status' => $status,
            ];
        })->all();
        $summary = collect($rows);
        $perPage = $this->perPage($request);
        $page = max(1, (int) $request->integer('page', 1));
        $paginator = new LengthAwarePaginator(
            array_slice($rows, ($page - 1) * $perPage, $perPage),
            count($rows),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
        $rows = $paginator->items();
        $categories = Kategori::orderBy('ket_kategori')->get(['idkategori', 'ket_kategori']);

        return view('admin.laporan.ringkasan', [
            'reportTitle' => 'Laporan Kerusakan Sarana',
            'reportDescription' => 'Pengaduan dipadankan ke sarana berdasarkan kategori dan nama lokasi yang sama.',
            'filterAction' => route('admin.reports.damage'),
            'filterFields' => [
                ['name' => 'dari', 'label' => 'Dari', 'type' => 'date'],
                ['name' => 'sampai', 'label' => 'Sampai', 'type' => 'date'],
                ['name' => 'kategori', 'label' => 'Kategori', 'type' => 'select', 'options' => $categories->map(fn ($category) => ['value' => $category->idkategori, 'label' => $category->ket_kategori])->all()],
            ],
            'rows' => $rows,
            'columns' => [
                ['key' => 'kode', 'label' => 'Kode Sarana'], ['key' => 'sarana', 'label' => 'Nama Sarana'],
                ['key' => 'lokasi', 'label' => 'Lokasi'], ['key' => 'kategori', 'label' => 'Kategori'],
                ['key' => 'jumlah', 'label' => 'Pengaduan Terkait'], ['key' => 'status', 'label' => 'Status Penanganan'],
            ],
            'paginator' => $paginator,
            'stats' => [
                ['label' => 'Sarana', 'value' => $paginator->total()],
                ['label' => 'Pengaduan Cocok', 'value' => $summary->sum('jumlah')],
                ['label' => 'Ada Laporan', 'value' => $summary->where('jumlah', '>', 0)->count()],
                ['label' => 'Tanpa Laporan', 'value' => $summary->where('jumlah', 0)->count()],
            ],
        ]);
    }

    private function validateDateRange(Request $request): void
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih kecil dari tanggal mulai.',
        ]);
    }

    private function statusOptions(): array
    {
        return [
            ['value' => 'baru', 'label' => 'Baru'],
            ['value' => 'menunggu_verifikasi', 'label' => 'Menunggu Verifikasi'],
            ['value' => 'menunggu_penugasan', 'label' => 'Menunggu Penugasan'],
            ['value' => 'ditugaskan', 'label' => 'Ditugaskan'],
            ['value' => 'diproses', 'label' => 'Diproses'],
            ['value' => 'dikerjakan', 'label' => 'Dikerjakan'],
            ['value' => 'selesai', 'label' => 'Selesai'],
            ['value' => 'ditolak', 'label' => 'Ditolak'],
        ];
    }

    private function handlingStats($reports): array
    {
        $states = $reports->map(fn ($report) => $report->aspirasi->status ?? 'baru');
        $total = $reports->count();
        $selesai = $states->filter(fn ($status) => $status === 'selesai')->count();
        $proses = $states->filter(fn ($status) => in_array($status, ['diproses', 'dikerjakan'], true))->count();
        $selesaiCount = $selesai;
        $belum = $states->filter(fn ($status) => in_array($status, ['baru', 'menunggu_verifikasi', 'menunggu_penugasan', 'ditugaskan'], true))->count();

        return ['total' => $total, 'baru' => $total - $selesaiCount - $proses - $belum, 'proses' => $proses, 'selesai' => $selesaiCount, 'belum' => $belum, 'persen' => $total ? round($selesaiCount / $total * 100) : 0];
    }

    private function statusLabel(string $status): string
    {
        return match ($status) {
            'baru' => 'Baru', 'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'menunggu_penugasan' => 'Menunggu Penugasan', 'ditugaskan' => 'Ditugaskan',
            'diproses' => 'Diproses', 'dikerjakan' => 'Dikerjakan',
            'selesai' => 'Selesai', 'ditolak' => 'Ditolak', default => ucfirst($status),
        };
    }

    private function buildStats($reports)
    {
        $total = $reports->count();
        $baru = $reports->filter(fn ($report) => in_array($report->aspirasi->status ?? 'baru', ['baru', 'menunggu_verifikasi', 'menunggu_penugasan'], true))->count();
        $proses = $reports->filter(fn ($report) => in_array($report->aspirasi->status ?? '', ['ditugaskan', 'diproses', 'dikerjakan'], true))->count();
        $selesai = $reports->filter(fn ($report) => ($report->aspirasi->status ?? '') === 'selesai')->count();

        return [
            'total' => $total,
            'baru' => $baru,
            'proses' => $proses,
            'selesai' => $selesai,
            'persen' => $total ? round($selesai / $total * 100) : 0,
        ];
    }

    public function getFilteredPengaduanQuery(Request $request)
    {
        return InputAspirasi::query()
            ->with(['siswa', 'kategori', 'aspirasi.petugas'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = trim($request->q);
                $query->where(function ($search) use ($keyword) {
                    $search->where('nomor_pengaduan', 'like', "%{$keyword}%")
                        ->orWhere('Lokasi', 'like', "%{$keyword}%")
                        ->orWhere('judul', 'like', "%{$keyword}%")
                        ->orWhereHas('siswa', fn ($student) => $student->where('nama', 'like', "%{$keyword}%"));
                });
            })
            ->when($request->filled('kategori'), fn ($query) => $query->where('id_Kategori', $request->kategori))
            ->when($request->filled('lokasi'), fn ($query) => $query->whereHas('lokasiRelation', fn ($location) => $location->where('id_lokasi', $request->lokasi)))
            ->when($request->filled('status'), fn ($query) => $query->whereHas('aspirasi', fn ($aspirasi) => $aspirasi->where('status', $request->status)))
            ->when($request->filled('dari'), fn ($query) => $query->whereDate('created_at', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($query) => $query->whereDate('created_at', '<=', $request->sampai))
            ->latest();
    }

    public function getDamageComplaints(Request $request)
    {
        return InputAspirasi::query()
            ->with('aspirasi')
            ->when($request->filled('dari'), fn ($query) => $query->whereDate('created_at', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($query) => $query->whereDate('created_at', '<=', $request->sampai))
            ->when($request->filled('kategori'), fn ($query) => $query->where('id_Kategori', $request->kategori))
            ->get();
    }

    public function getHandlingPengaduanQuery(Request $request)
    {
        return InputAspirasi::query()
            ->with(['siswa', 'kategori', 'aspirasi.petugas'])
            ->when($request->filled('dari'), fn ($query) => $query->whereDate('created_at', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($query) => $query->whereDate('created_at', '<=', $request->sampai))
            ->when($request->filled('kategori'), fn ($query) => $query->where('id_Kategori', $request->kategori))
            ->when($request->filled('petugas'), fn ($query) => $query->whereHas('aspirasi', fn ($aspirasi) => $aspirasi->where('idpetugas', $request->petugas)))
            ->when($request->filled('status'), fn ($query) => $query->whereHas('aspirasi', fn ($aspirasi) => $aspirasi->where('status', $request->status)))
            ->latest();
    }

    private function perPage(Request $request): int
    {
        $perPage = (int) $request->input('per_page', 10);
        return in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 10;
    }
}
