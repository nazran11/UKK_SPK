<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\InputAspirasi;
use App\Models\LampiranPenanganan;
use App\Models\PengaduanStatusHistory;
use App\Models\PengaduanConversation;
use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class TransactionController extends Controller
{
    public function verify(Request $request)
    {
        $request->validate(['tanggal' => ['nullable', 'date']]);
        $reports = InputAspirasi::with(['siswa', 'kategori', 'aspirasi'])
            ->whereHas('aspirasi', fn ($q) => $q->whereIn('status', ['baru', 'menunggu_verifikasi']))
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
            ->when($request->filled('tanggal'), fn ($query) => $query->whereDate('created_at', $request->tanggal))
            ->when($request->sort === 'oldest', fn ($query) => $query->oldest(), fn ($query) => $query->latest())
            ->paginate(10)
            ->withQueryString();
        $categories = \App\Models\Kategori::where('status', 'aktif')->orderBy('ket_kategori')->get();

        return view('transaksi.verifikasi', compact('reports', 'categories'));
    }

    public function accept(Request $request, InputAspirasi $pengaduan)
    {
        $request->validate(['keterangan' => ['nullable', 'string', 'max:1000']]);

        DB::transaction(function () use ($pengaduan, $request) {
            $pengaduanLocked = InputAspirasi::whereKey($pengaduan->idPelaporan)->lockForUpdate()->firstOrFail();
            $aspirasi = Aspirasi::where('idpelaporan', $pengaduanLocked->idPelaporan)->lockForUpdate()->first();
            abort_if(!$aspirasi, 404, 'Data penanganan pengaduan tidak ditemukan.');
            abort_unless(in_array($aspirasi->status, ['baru', 'menunggu_verifikasi'], true), 422, 'Pengaduan sudah tidak dalam tahap verifikasi.');
            $before = $aspirasi->status;
            $aspirasi->update([
                'status' => 'menunggu_penugasan',
                'verified_by' => Auth::id(),
                'verified_at' => now(),
                'rejection_reason' => null,
            ]);
            PengaduanConversation::firstOrCreate(['idpelaporan' => $pengaduan->idPelaporan]);
            $this->history($pengaduan, 'Pengaduan diterima', $before, 'menunggu_penugasan', $request->keterangan ?: 'Pengaduan diverifikasi oleh admin.');
        });

        return back()->with('success', 'Pengaduan berhasil diterima dan siap ditugaskan.');
    }

    public function reject(Request $request, InputAspirasi $pengaduan)
    {
        $request->validate(['alasan' => ['required', 'string', 'min:5', 'max:1000']]);

        DB::transaction(function () use ($pengaduan, $request) {
            $pengaduanLocked = InputAspirasi::whereKey($pengaduan->idPelaporan)->lockForUpdate()->firstOrFail();
            $aspirasi = Aspirasi::where('idpelaporan', $pengaduanLocked->idPelaporan)->lockForUpdate()->first();
            abort_if(!$aspirasi, 404, 'Data penanganan pengaduan tidak ditemukan.');
            abort_unless(in_array($aspirasi->status, ['baru', 'menunggu_verifikasi'], true), 422, 'Pengaduan sudah tidak dalam tahap verifikasi.');
            $before = $aspirasi->status;
            $aspirasi->update([
                'status' => 'ditolak',
                'verified_by' => Auth::id(),
                'verified_at' => now(),
                'rejection_reason' => $request->alasan,
            ]);
            $this->history($pengaduan, 'Pengaduan ditolak', $before, 'ditolak', $request->alasan);
        });

        return back()->with('success', 'Pengaduan berhasil ditolak beserta alasannya.');
    }

    public function assignment(Request $request)
    {
        $request->validate(['tanggal' => ['nullable', 'date']]);
        $reports = InputAspirasi::with(['siswa', 'kategori', 'aspirasi.petugas'])
            ->whereHas('aspirasi', fn ($q) => $q->whereIn('status', ['menunggu_penugasan', 'ditugaskan']))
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
            ->when($request->filled('status'), fn ($query) => $query->whereHas('aspirasi', fn ($aspirasi) => $aspirasi->where('status', $request->status)))
            ->when($request->filled('petugas'), fn ($query) => $query->whereHas('aspirasi', fn ($aspirasi) => $aspirasi->where('idpetugas', $request->petugas)))
            ->when($request->filled('tanggal'), fn ($query) => $query->whereDate('created_at', $request->tanggal))
            ->when($request->sort === 'oldest', fn ($query) => $query->oldest(), fn ($query) => $query->latest())
            ->paginate(10)
            ->withQueryString();
        $petugas = Petugas::with('user')->where('status', 'aktif')->orderBy('nama')->get();
        $categories = \App\Models\Kategori::where('status', 'aktif')->orderBy('ket_kategori')->get();

        return view('transaksi.penugasan', compact('reports', 'petugas', 'categories'));
    }

    public function assign(Request $request, InputAspirasi $pengaduan)
    {
        $request->validate([
            'idpetugas' => ['required', 'integer', 'exists:admin,idpetugas'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($pengaduan, $request) {
            $pengaduanLocked = InputAspirasi::whereKey($pengaduan->idPelaporan)->lockForUpdate()->firstOrFail();
            $aspirasi = Aspirasi::where('idpelaporan', $pengaduanLocked->idPelaporan)->lockForUpdate()->first();
            abort_if(!$aspirasi, 404, 'Data penanganan pengaduan tidak ditemukan.');
            abort_unless(in_array($aspirasi->status, ['menunggu_penugasan', 'ditugaskan'], true), 422, 'Pengaduan sudah tidak dalam tahap penugasan.');
            $before = $aspirasi->status;
            $aspirasi->update([
                'idpetugas' => $request->idpetugas,
                'status' => 'ditugaskan',
                'started_at' => null,
                'progress' => 0,
                'feedback' => $request->catatan,
            ]);
            $this->history($pengaduan, 'Petugas ditugaskan', $before, 'ditugaskan', $request->catatan ?: 'Petugas ditugaskan oleh admin.');
        });

        return back()->with('success', 'Petugas berhasil ditugaskan ke pengaduan.');
    }

    public function petugasDetail(Request $request, InputAspirasi $pengaduan)
    {
        $aspirasi = $pengaduan->aspirasi;
        abort_if(!$aspirasi, 404, 'Data penanganan pengaduan tidak ditemukan.');
        $petugas = Petugas::where('id_user', $request->user()->id_user)->firstOrFail();
        abort_if((int) $aspirasi->idpetugas !== (int) $petugas->idpetugas, 403, 'Pengaduan tidak ditugaskan kepada Anda.');

        $pengaduan->load(['siswa.user', 'kategori', 'aspirasi.petugas.user', 'aspirasi.lampiran', 'history.user', 'conversation.messages.user']);
        return view('petugas.rincian-pengaduan', compact('pengaduan'));
    }

    public function handling(Request $request)
    {
        $request->validate(['tanggal' => ['nullable', 'date']]);
        $query = InputAspirasi::with(['siswa', 'kategori', 'aspirasi.petugas'])
            ->whereHas('aspirasi', function ($q) use ($request) {
                $q->whereIn('status', ['ditugaskan', 'diproses', 'dikerjakan']);
                if ($request->user()->role === 'petugas') {
                    $petugas = Petugas::where('id_user', $request->user()->id_user)->first();
                    $q->where('idpetugas', $petugas?->idpetugas);
                }
            });

        $query->when($request->filled('q'), function ($searchQuery) use ($request) {
            $keyword = trim($request->q);
            $searchQuery->where(function ($search) use ($keyword) {
                $search->where('nomor_pengaduan', 'like', "%{$keyword}%")
                    ->orWhere('Lokasi', 'like', "%{$keyword}%")
                    ->orWhere('judul', 'like', "%{$keyword}%")
                    ->orWhereHas('siswa', fn ($student) => $student->where('nama', 'like', "%{$keyword}%"));
            });
        })
        ->when($request->filled('kategori'), fn ($searchQuery) => $searchQuery->where('id_Kategori', $request->kategori))
        ->when($request->filled('status'), fn ($searchQuery) => $searchQuery->whereHas('aspirasi', fn ($aspirasi) => $aspirasi->where('status', $request->status)))
        ->when($request->filled('tanggal'), fn ($searchQuery) => $searchQuery->whereDate('created_at', $request->tanggal))
        ->when($request->sort === 'oldest', fn ($searchQuery) => $searchQuery->oldest(), fn ($searchQuery) => $searchQuery->latest());

        $reports = $query->paginate(10)->withQueryString();
        $categories = \App\Models\Kategori::where('status', 'aktif')->orderBy('ket_kategori')->get();
        return view('transaksi.penanganan', compact('reports', 'categories'));
    }

    public function progress(Request $request, InputAspirasi $pengaduan)
    {
        $aspirasi = $pengaduan->aspirasi;
        abort_if(!$aspirasi, 404, 'Data penanganan pengaduan tidak ditemukan.');
        abort_unless(in_array($aspirasi->status, ['ditugaskan', 'diproses', 'dikerjakan'], true), 422, 'Pengaduan belum dapat diperbarui progresnya.');
        if ($request->user()->role === 'petugas') {
            $petugas = Petugas::where('id_user', $request->user()->id_user)->firstOrFail();
            abort_if(!$aspirasi || (int) $aspirasi->idpetugas !== (int) $petugas->idpetugas, 403, 'Pengaduan ini tidak ditugaskan kepada Anda.');
        }

        $request->validate([
            'progress' => ['required', 'integer', 'between:1,99'],
            'progress_note' => ['required', 'string', 'min:3', 'max:1000'],
            'foto_sebelum' => ['nullable', 'array', 'max:5'],
            'foto_sebelum.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $photoPaths = [];
        try {
            DB::transaction(function () use ($request, $pengaduan, $aspirasi, &$photoPaths) {
                $lockedAspirasi = Aspirasi::whereKey($aspirasi->idfeedback)->lockForUpdate()->firstOrFail();
                abort_unless(in_array($lockedAspirasi->status, ['ditugaskan', 'diproses', 'dikerjakan'], true), 422, 'Pengaduan belum dapat diperbarui progresnya.');
                $before = $lockedAspirasi->status;
                $aspirasi = $lockedAspirasi;
                $photos = $request->file('foto_sebelum', []);
                foreach ($photos as $photo) {
                    $path = $photo->store('images/penanganan', 'public');
                    if (!$path) {
                        throw new \RuntimeException('Dokumentasi penanganan gagal disimpan.');
                    }
                    $photoPaths[] = ['file' => $photo, 'path' => $path];
                }
                $firstPhotoPath = $photoPaths[0]['path'] ?? null;

                $aspirasi->update([
                    'status' => 'dikerjakan',
                    'progress' => $request->progress,
                    'progress_note' => $request->progress_note,
                    'foto_sebelum' => $firstPhotoPath ?: $aspirasi->foto_sebelum,
                    'started_at' => $aspirasi->started_at ?: now(),
                ]);

                foreach ($photoPaths as $uploaded) {
                    $photo = $uploaded['file'];
                    $path = $uploaded['path'];
                    LampiranPenanganan::create([
                        'id_penanganan' => $aspirasi->idfeedback,
                        'jalur_file' => $path,
                        'nama_file' => basename($path),
                        'jenis_file' => $photo->getMimeType(),
                        'ukuran_file' => $photo->getSize(),
                        'tahap' => 'proses',
                        'keterangan' => 'Dokumentasi progres penanganan',
                    ]);
                }

                $this->history($pengaduan, 'Progres penanganan diperbarui', $before, 'dikerjakan', $request->progress_note);
            });
        } catch (Throwable $exception) {
            foreach ($photoPaths as $uploaded) {
                Storage::disk('public')->delete($uploaded['path']);
            }
            throw $exception;
        }

        return back()->with('success', 'Progres penanganan berhasil diperbarui.');
    }

    public function resolution(Request $request)
    {
        $request->validate(['tanggal' => ['nullable', 'date']]);
        $query = InputAspirasi::with(['siswa', 'kategori', 'aspirasi.petugas'])
            ->whereHas('aspirasi', fn ($q) => $q->whereIn('status', ['dikerjakan', 'diproses', 'selesai']))
            ->latest();

        if ($request->user()->role === 'petugas') {
            $petugas = Petugas::where('id_user', $request->user()->id_user)->first();
            $query->whereHas('aspirasi', fn ($q) => $q->where('idpetugas', $petugas?->idpetugas));
        }

        $query->when($request->filled('q'), function ($searchQuery) use ($request) {
            $keyword = trim($request->q);
            $searchQuery->where(function ($search) use ($keyword) {
                $search->where('nomor_pengaduan', 'like', "%{$keyword}%")
                    ->orWhere('Lokasi', 'like', "%{$keyword}%")
                    ->orWhere('judul', 'like', "%{$keyword}%")
                    ->orWhereHas('siswa', fn ($student) => $student->where('nama', 'like', "%{$keyword}%"));
            });
        })
        ->when($request->filled('kategori'), fn ($searchQuery) => $searchQuery->where('id_Kategori', $request->kategori))
        ->when($request->filled('status'), fn ($searchQuery) => $searchQuery->whereHas('aspirasi', fn ($aspirasi) => $aspirasi->where('status', $request->status)))
        ->when($request->filled('tanggal'), fn ($searchQuery) => $searchQuery->whereDate('created_at', $request->tanggal))
        ->when($request->sort === 'oldest', fn ($searchQuery) => $searchQuery->oldest(), fn ($searchQuery) => $searchQuery->latest());

        $reports = $query->paginate(10)->withQueryString();
        $categories = \App\Models\Kategori::where('status', 'aktif')->orderBy('ket_kategori')->get();
        return view('transaksi.penyelesaian', compact('reports', 'categories'));
    }

    public function complete(Request $request, InputAspirasi $pengaduan)
    {
        $aspirasi = $pengaduan->aspirasi;
        abort_if(!$aspirasi, 404, 'Data penanganan pengaduan tidak ditemukan.');
        abort_unless(in_array($aspirasi->status, ['diproses', 'dikerjakan'], true), 422, 'Pengaduan belum dapat diselesaikan pada tahap ini.');
        if ($request->user()->role === 'petugas') {
            $petugas = Petugas::where('id_user', $request->user()->id_user)->firstOrFail();
            abort_if((int) $aspirasi->idpetugas !== (int) $petugas->idpetugas, 403, 'Pengaduan ini tidak ditugaskan kepada Anda.');
        }

        $request->validate([
            'resolution_note' => ['required', 'string', 'min:5', 'max:1000'],
            'foto_sesudah' => ['required', 'array', 'min:1', 'max:5'],
            'foto_sesudah.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $photoPaths = [];
        try {
            DB::transaction(function () use ($request, $pengaduan, $aspirasi, &$photoPaths) {
                $lockedAspirasi = Aspirasi::whereKey($aspirasi->idfeedback)->lockForUpdate()->firstOrFail();
                abort_unless(in_array($lockedAspirasi->status, ['diproses', 'dikerjakan'], true), 422, 'Pengaduan belum dapat diselesaikan pada tahap ini.');
                $before = $lockedAspirasi->status;
                $aspirasi = $lockedAspirasi;
                $photos = $request->file('foto_sesudah', []);
                foreach ($photos as $photo) {
                    $path = $photo->store('images/penanganan', 'public');
                    if (!$path) {
                        throw new \RuntimeException('Foto hasil penanganan gagal disimpan.');
                    }
                    $photoPaths[] = ['file' => $photo, 'path' => $path];
                }
                $firstPhotoPath = $photoPaths[0]['path'];

                $aspirasi->update([
                    'status' => 'selesai',
                    'progress' => 100,
                    'resolution_note' => $request->resolution_note,
                    'foto_sesudah' => $firstPhotoPath,
                    'completed_at' => now(),
                ]);

                foreach ($photoPaths as $uploaded) {
                    $photo = $uploaded['file'];
                    $path = $uploaded['path'];
                    LampiranPenanganan::create([
                        'id_penanganan' => $aspirasi->idfeedback,
                        'jalur_file' => $path,
                        'nama_file' => basename($path),
                        'jenis_file' => $photo->getMimeType(),
                        'ukuran_file' => $photo->getSize(),
                        'tahap' => 'sesudah',
                        'keterangan' => 'Dokumentasi setelah penanganan',
                    ]);
                }

                $this->history($pengaduan, 'Pengaduan diselesaikan', $before, 'selesai', $request->resolution_note);
            });
        } catch (Throwable $exception) {
            foreach ($photoPaths as $uploaded) {
                Storage::disk('public')->delete($uploaded['path']);
            }
            throw $exception;
        }

        return back()->with('success', 'Pengaduan berhasil diselesaikan.');
    }

    private function history(InputAspirasi $pengaduan, string $activity, ?string $before, string $after, ?string $note): void
    {
        PengaduanStatusHistory::create([
            'idpelaporan' => $pengaduan->idPelaporan,
            'id_user' => Auth::id(),
            'aktivitas' => $activity,
            'status_sebelum' => $before,
            'status_sesudah' => $after,
            'keterangan' => $note,
        ]);
    }
}
