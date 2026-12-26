<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Sarana;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class SaranaController extends Controller
{
    public function index(Request $request)
    {
        $sarana = Sarana::with(['kategori', 'lokasi'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = trim($request->q);
                $query->where(function ($search) use ($keyword) {
                    $search->where('kode_sarana', 'like', "%{$keyword}%")
                        ->orWhere('nama_sarana', 'like', "%{$keyword}%")
                        ->orWhereHas('kategori', fn ($kategori) => $kategori->where('ket_kategori', 'like', "%{$keyword}%"))
                        ->orWhereHas('lokasi', fn ($lokasi) => $lokasi->where('nama_lokasi', 'like', "%{$keyword}%"));
                });
            })
            ->when($request->filled('kategori'), fn ($query) => $query->where('idkategori', $request->kategori))
            ->when($request->filled('lokasi'), fn ($query) => $query->where('id_lokasi', $request->lokasi))
            ->when($request->filled('kondisi'), fn ($query) => $query->where('kondisi', $request->kondisi))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status));

        $sarana = match ($request->get('sort')) {
            'name_desc' => $sarana->orderByDesc('nama_sarana'),
            'jumlah_desc' => $sarana->orderByDesc('jumlah'),
            'jumlah_asc' => $sarana->orderBy('jumlah'),
            'latest' => $sarana->latest('created_at'),
            'oldest' => $sarana->oldest('created_at'),
            default => $sarana->orderBy('nama_sarana'),
        };

        $sarana = $sarana->paginate(10)->withQueryString();
        $kategori = Kategori::orderBy('ket_kategori')->get();
        $lokasi = Lokasi::orderBy('nama_lokasi')->get();

        return view('admin.data.data-sarana', compact('sarana', 'kategori', 'lokasi'));
    }

    public function create()
    {
        return redirect()->route('admin.sarana.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_sarana' => ['required', 'string', 'max:255'],
            'idkategori' => ['required', 'integer', 'exists:kategori,idkategori'],
            'id_lokasi' => ['required', 'integer', 'exists:lokasi,id_lokasi'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kondisi' => ['required', 'string', Rule::in(['baik', 'rusak_ringan', 'rusak_berat'])],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'string', Rule::in(['aktif', 'nonaktif'])],
        ]);

        try {
            DB::transaction(function () use ($data) {
                Sarana::create(array_merge($data, ['kode_sarana' => $this->generateUniqueCode()]));
            }, 3);
        } catch (QueryException $exception) {
            if ($this->isUniqueViolation($exception)) {
                return back()->withInput()->with('error', 'Kode sarana bentrok. Silakan coba kembali.');
            }
            throw $exception;
        }

        return redirect()->route('admin.sarana.index')->with('success', 'Data sarana berhasil ditambahkan.');
    }

    public function edit(Sarana $sarana)
    {
        $kategori = Kategori::where('status', 'aktif')->orderBy('ket_kategori')->get();
        $lokasi = Lokasi::where('status', 'aktif')->orderBy('nama_lokasi')->get();
        return view('admin.data.data-sarana-edit', compact('sarana', 'kategori', 'lokasi'));
    }

    public function update(Request $request, Sarana $sarana)
    {
        $data = $request->validate([
            'nama_sarana' => ['required', 'string', 'max:255'],
            'idkategori' => ['required', 'integer', 'exists:kategori,idkategori'],
            'id_lokasi' => ['required', 'integer', 'exists:lokasi,id_lokasi'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kondisi' => ['required', 'string', Rule::in(['baik', 'rusak_ringan', 'rusak_berat'])],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'string', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $sarana->update($data);
        return redirect()->route('admin.sarana.index')->with('success', 'Data sarana berhasil diperbarui.');
    }

    public function destroy(Sarana $sarana)
    {
        try {
            $sarana->delete();
        } catch (QueryException) {
            return redirect()->route('admin.sarana.index')->with('error', 'Data sarana gagal dihapus karena masih digunakan data lain.');
        }

        return redirect()->route('admin.sarana.index')->with('success', 'Data sarana berhasil dihapus.');
    }

    private function generateUniqueCode(): string
    {
        $prefix = 'SRN-' . now()->format('Ymd') . '-';
        $lastNumber = (int) Sarana::query()
            ->where('kode_sarana', 'like', $prefix . '%')
            ->lockForUpdate()
            ->get(['kode_sarana'])
            ->map(fn ($sarana) => (int) substr($sarana->kode_sarana, strlen($prefix)))
            ->max();

        for ($attempt = 1; $attempt <= 9999; $attempt++) {
            $code = $prefix . str_pad((string) ($lastNumber + $attempt), 4, '0', STR_PAD_LEFT);
            if (!Sarana::where('kode_sarana', $code)->exists()) {
                return $code;
            }
        }

        throw new \RuntimeException('Nomor kode sarana hari ini sudah mencapai batas.');
    }

    private function isUniqueViolation(QueryException $exception): bool
    {
        $sqlState = $exception->errorInfo[0] ?? null;
        $driverCode = (string) ($exception->errorInfo[1] ?? '');
        return $sqlState === '23000' && in_array($driverCode, ['1062', '19'], true);
    }
}
