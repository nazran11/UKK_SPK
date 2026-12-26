<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\InputAspirasi;
use App\Models\Kategori;
use App\Models\LampiranPengaduan;
use App\Models\Lokasi;
use App\Models\Sarana;
use App\Models\PengaduanStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ComplaintController extends Controller
{
    public function formPengaduanSiswa()
    {
        $categories = Kategori::where('status', 'aktif')->orderBy('ket_kategori')->get();
        $locations = Lokasi::where('status', 'aktif')->orderBy('nama_lokasi')->get();
        $assets = Sarana::with(['kategori', 'lokasi'])->where('status', 'aktif')->orderBy('nama_sarana')->get();

        return view('siswa.buat-pengaduan', compact('categories', 'locations', 'assets'));
    }

    public function index(Request $request)
    {
        $request->validate([
            'tanggal' => ['nullable', 'date'],
        ]);
        $reports = $this->queryReports($request)->paginate(10)->withQueryString();
        $categories = Kategori::orderBy('ket_kategori')->get();
        return view('pengaduan.daftar', compact('reports', 'categories'));
    }

    public function incoming(Request $request)
    {
        $reports = $this->queryReports($request)->whereHas('aspirasi', fn ($q) => $q->whereIn('status', ['baru', 'menunggu_verifikasi']))->paginate(10)->withQueryString();
        return view('pengaduan.masuk', compact('reports'));
    }

    public function processing(Request $request)
    {
        $reports = $this->queryReports($request)->whereHas('aspirasi', fn ($q) => $q->whereIn('status', ['ditugaskan', 'diproses', 'dikerjakan']))->paginate(10)->withQueryString();
        return view('pengaduan.diproses', compact('reports'));
    }

    public function completed(Request $request)
    {
        $reports = $this->queryReports($request)->whereHas('aspirasi', fn ($q) => $q->where('status', 'selesai'))->paginate(10)->withQueryString();
        return view('pengaduan.selesai', compact('reports'));
    }

    public function history(Request $request)
    {
        $history = PengaduanStatusHistory::with(['report.siswa', 'report.aspirasi', 'user'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = trim($request->q);
                $query->where('aktivitas', 'like', "%{$keyword}%")
                    ->orWhere('keterangan', 'like', "%{$keyword}%")
                    ->orWhereHas('report', fn ($report) => $report->where('nomor_pengaduan', 'like', "%{$keyword}%"));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('pengaduan.riwayat', compact('history'));
    }

    public function studentIndex(Request $request)
    {
        $siswa = Auth::user()->siswa;
        abort_if(!$siswa, 403, 'Akun ini belum terhubung dengan data siswa.');

        $reports = InputAspirasi::with(['kategori', 'aspirasi.petugas'])
            ->where('nis', $siswa->nis)
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = trim($request->q);
                $query->where(function ($search) use ($keyword) {
                    $search->where('nomor_pengaduan', 'like', "%{$keyword}%")
                        ->orWhere('Lokasi', 'like', "%{$keyword}%")
                        ->orWhere('judul', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->whereHas('aspirasi', fn ($aspirasi) => $aspirasi->where('status', $request->status)))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('siswa.daftar-pengaduan', compact('reports'));
    }

    public function studentShow(InputAspirasi $pengaduan)
    {
        $siswa = Auth::user()->siswa;
        abort_if(!$siswa || $pengaduan->nis !== $siswa->nis, 403, 'Pengaduan tidak milik siswa ini.');

        $pengaduan->load(['siswa', 'kategori', 'lampiran', 'aspirasi.petugas', 'aspirasi.lampiran', 'history.user', 'conversation.messages.user']);
        return view('siswa.rincian-pengaduan', compact('pengaduan'));
    }

    public function studentHistory(Request $request)
    {
        $siswa = Auth::user()->siswa;
        abort_if(!$siswa, 403, 'Akun ini belum terhubung dengan data siswa.');

        $history = PengaduanStatusHistory::with(['report.aspirasi', 'user'])
            ->whereHas('report', fn ($report) => $report->where('nis', $siswa->nis))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('siswa.riwayat-pengaduan', compact('history'));
    }

    public function show(InputAspirasi $pengaduan)
    {
        $pengaduan->load(['siswa.user', 'kategori', 'lampiran', 'aspirasi.petugas.user', 'aspirasi.lampiran', 'history.user', 'conversation.messages.user']);
        return view('pengaduan.rincian', compact('pengaduan'));
    }

    public function studentStore(Request $request)
    {
        $request->validate([
            'id_Kategori' => ['required', 'integer', 'exists:kategori,idkategori'],
            'id_lokasi' => ['required', 'integer', 'exists:lokasi,id_lokasi'],
            'id_sarana' => ['required', 'integer', 'exists:sarana,id_sarana'],
            'judul' => ['required', 'string', 'max:255'],
            'Ket' => ['required', 'string'],
            'foto_bukti' => ['nullable', 'array', 'max:5'],
            'foto_bukti.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $siswa = Auth::user()->siswa;
        abort_if(!$siswa, 403, 'Akun ini belum terhubung dengan data siswa.');

        $location = Lokasi::where('status', 'aktif')->findOrFail($request->id_lokasi);
        $asset = Sarana::where('status', 'aktif')->findOrFail($request->id_sarana);
        abort_unless((int) $asset->id_lokasi === (int) $location->id_lokasi, 422, 'Sarana tidak berada di lokasi yang dipilih.');
        abort_unless((int) $asset->idkategori === (int) $request->id_Kategori, 422, 'Sarana tidak sesuai dengan kategori yang dipilih.');

        $photoPaths = [];
        try {
            DB::transaction(function () use ($request, $siswa, $location, $asset, &$photoPaths) {
                $photos = $request->file('foto_bukti', []);
                foreach ($photos as $photo) {
                    $path = $photo->store('images/pengaduan', 'public');
                    if (!$path) {
                        throw new \RuntimeException('Foto bukti gagal disimpan.');
                    }
                    $photoPaths[] = ['file' => $photo, 'path' => $path];
                }

                $firstPhotoPath = $photoPaths[0]['path'] ?? null;

                $report = InputAspirasi::create([
                    'nomor_pengaduan' => 'PGD-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)),
                    'nis' => $siswa->nis,
                    'id_Kategori' => $request->id_Kategori,
                    'Lokasi' => $location->nama_lokasi,
                    'id_lokasi' => $location->id_lokasi,
                    'id_sarana' => $asset->id_sarana,
                    'judul' => $request->judul,
                    'Ket' => $request->Ket,
                    'foto_bukti' => $firstPhotoPath,
                ]);

                foreach ($photoPaths as $uploaded) {
                    $photo = $uploaded['file'];
                    $path = $uploaded['path'];
                    LampiranPengaduan::create([
                        'id_pengaduan' => $report->idPelaporan,
                        'jalur_file' => $path,
                        'nama_file' => basename($path),
                        'jenis_file' => $photo->getMimeType(),
                        'ukuran_file' => $photo->getSize(),
                        'keterangan' => 'Foto bukti pengaduan',
                    ]);
                }

                Aspirasi::create([
                    'idpelaporan' => $report->idPelaporan,
                    'id_kategori' => $report->id_Kategori,
                    'status' => 'baru',
                ]);

                PengaduanStatusHistory::create([
                    'idpelaporan' => $report->idPelaporan,
                    'id_user' => Auth::id(),
                    'aktivitas' => 'Pengaduan diajukan',
                    'status_sebelum' => null,
                    'status_sesudah' => 'baru',
                    'keterangan' => 'Pengaduan dibuat oleh siswa.',
                ]);
            });
        } catch (Throwable $exception) {
            foreach ($photoPaths as $uploaded) {
                Storage::disk('public')->delete($uploaded['path']);
            }
            throw $exception;
        }

        return redirect()->route('siswa.dashboard')->with('success', 'Pengaduan berhasil dikirim dan menunggu verifikasi.');
    }

    private function queryReports(Request $request)
    {
        return InputAspirasi::with(['siswa.user', 'kategori', 'aspirasi.petugas'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = trim($request->q);
                $query->where(function ($search) use ($keyword) {
                    $search->where('nomor_pengaduan', 'like', "%{$keyword}%")
                        ->orWhere('Lokasi', 'like', "%{$keyword}%")
                        ->orWhere('judul', 'like', "%{$keyword}%")
                        ->orWhereHas('siswa', fn ($student) => $student->where('nama', 'like', "%{$keyword}%"));
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->whereHas('aspirasi', fn ($aspirasi) => $aspirasi->where('status', $request->status)))
            ->when($request->filled('kategori'), fn ($query) => $query->where('id_Kategori', $request->kategori))
            ->when($request->filled('tanggal'), fn ($query) => $query->whereDate('created_at', $request->tanggal))
            ->latest();
    }
}
