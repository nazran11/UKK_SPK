<?php

namespace App\Http\Controllers;

use App\Models\InputAspirasi;
use App\Models\Kategori;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SuratLaporanController extends Controller
{
    private array $t = [
        'aspirasi' => 'input_aspirasi',
        'feedback' => 'aspirasi',
        'siswa' => 'siswa',
        'kategori' => 'kategori',
        'admin' => 'admin',
    ];

    private array $c = [
        'id' => 'idPelaporan',
        'nis' => 'nis',
        'kategori_id' => 'id_Kategori',
        'lokasi' => 'Lokasi',
        'ket' => 'Ket',
        'tanggal' => 'created_at',
        'status' => 'status',
        'fb_pelaporan' => 'idpelaporan',
        'fb_petugas' => 'idpetugas',
        'fb_isi' => 'feedback',
        'siswa_nis' => 'nis',
        'siswa_nama' => 'nama',
        'siswa_kelas' => 'kelas',
        'kat_id' => 'idkategori',
        'kat_nama' => 'ket_kategori',
        'admin_id' => 'idpetugas',
        'admin_nama' => 'nama',
    ];

    public function show(Request $request)
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih kecil dari tanggal mulai.',
        ]);

        $filter = [
            'dari' => $request->input('dari'),
            'sampai' => $request->input('sampai'),
            'kategori' => $request->input('kategori'),
            'status' => $request->input('status'),
            'id' => $request->input('id'),
        ];

        if ($filter['id']) {
            abort_unless(
                $request->user()?->role === 'admin' && InputAspirasi::whereKey($filter['id'])->exists(),
                404
            );
        }

        $query = InputAspirasi::query()
            ->with(['siswa', 'kategori', 'aspirasi.petugas'])
            ->when($filter['id'], fn ($q) => $q->where('idPelaporan', $filter['id']))
            ->when($filter['dari'], fn ($q) => $q->whereDate('created_at', '>=', $filter['dari']))
            ->when($filter['sampai'], fn ($q) => $q->whereDate('created_at', '<=', $filter['sampai']))
            ->when($filter['kategori'], fn ($q) => $q->where('id_Kategori', $filter['kategori']))
            ->when($filter['status'], function ($q) use ($filter) {
                $q->whereHas('aspirasi', function ($aspirasi) use ($filter) {
                    if ($filter['status'] === 'baru') {
                        $aspirasi->whereIn('status', ['baru', 'menunggu_verifikasi', 'menunggu_penugasan', 'ditolak']);
                    } elseif ($filter['status'] === 'proses') {
                        $aspirasi->whereIn('status', ['ditugaskan', 'diproses', 'dikerjakan']);
                    } elseif ($filter['status'] === 'selesai') {
                        $aspirasi->where('status', 'selesai');
                    }
                });
            })
            ->orderBy('created_at');

        $data = $query->get()->map(function ($report) {
            $aspirasi = $report->aspirasi;
            [$kode, $label] = $this->statusInfo($aspirasi?->status);

            return (object) [
                'tanggal' => $report->created_at,
                'nomor_pengaduan' => $report->nomor_pengaduan ?: 'PGD-' . $report->idPelaporan,
                'nis' => $report->siswa->nis ?? '-',
                'siswa' => $report->siswa->nama ?? '-',
                'kelas' => $report->siswa->kelas ?? '',
                'kategori' => $report->kategori->ket_kategori ?? '-',
                'lokasi' => $report->Lokasi,
                'ket' => $report->judul ?: $report->Ket,
                'feedback' => $aspirasi?->feedback ?: $aspirasi?->resolution_note,
                'petugas' => $aspirasi?->petugas?->nama,
                'status_kode' => $kode,
                'status_label' => $label,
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

        $kategoriList = Kategori::query()
            ->select('idkategori as id', 'ket_kategori as nama')
            ->orderBy('ket_kategori')
            ->get();

        $sekarang = Carbon::now()->locale('id');
        $romawi = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $nomor = sprintf('%03d/LAP-SARPRAS/%s/%d', (int) $request->input('no', 1), $romawi[$sekarang->month], $sekarang->year);

        $user = $request->user();
        $penandatangan = [
            'nama' => $user->nama ?: $user->username ?: '',
            'jabatan' => 'Admin Pengaduan Sarana',
        ];

        $sekolah = [
            'induk' => 'SMK Teknologi Industri Pembangunan',
            'nama' => 'SMK TI Pembangunan Cimahi',
            'alamat' => 'Kota Cimahi, Jawa Barat',
            'kontak' => '',
            'kepsek' => '',
            'nip_kepsek' => '',
        ];

        return view('admin.laporan.surat', [
            'sekolah'       => $sekolah,
            'nomor'         => $nomor,
            'tanggalSurat'  => $sekarang->translatedFormat('j F Y'),
            'dicetak'       => $sekarang->translatedFormat('j F Y, H.i') . ' WIB',
            'periodeTeks'   => $this->periodeTeks($filter, $data),
            'filter'        => $filter,
            'kategoriList'  => $kategoriList,
            'data'          => $data,
            'ringkasan'     => $ringkasan,
            'perKategori'   => $perKategori,
            'penandatangan' => $penandatangan,
        ]);
    }

    /** Menyeragamkan teks status dari database menjadi tiga kelompok. */
    private function statusInfo(?string $status): array
    {
        $s = strtolower((string) $status);
        if (str_contains($s, 'selesai')) return ['selesai', 'Selesai'];
        if (in_array($s, ['ditugaskan', 'diproses', 'dikerjakan'], true)) return ['proses', 'Diproses'];
        if ($s === 'ditolak') return ['baru', 'Ditolak'];
        return ['baru', 'Baru'];
    }

    /** Teks periode laporan, misalnya "1 Desember 2026 s.d. 31 Desember 2026". */
    private function periodeTeks(array $filter, $data): string
    {
        $format = fn($tgl) => Carbon::parse($tgl)->locale('id')->translatedFormat('j F Y');

        if ($filter['dari'] && $filter['sampai']) return $format($filter['dari']) . ' s.d. ' . $format($filter['sampai']);
        if ($filter['dari'])   return 'sejak ' . $format($filter['dari']);
        if ($filter['sampai']) return 'sampai dengan ' . $format($filter['sampai']);

        $tanggal = $data->pluck('tanggal')->filter();
        if ($tanggal->isEmpty()) return 'seluruh periode';
        return $format($tanggal->min()) . ' s.d. ' . $format($tanggal->max());
    }
}
