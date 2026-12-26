<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class LokasiController extends Controller
{
    public function index(Request $request)
    {
        $lokasi = Lokasi::with('parent')
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = trim($request->q);
                $query->where(function ($search) use ($keyword) {
                    $search->where('kode_lokasi', 'like', "%{$keyword}%")
                        ->orWhere('nama_lokasi', 'like', "%{$keyword}%")
                        ->orWhere('keterangan', 'like', "%{$keyword}%")
                        ->orWhereHas('parent', fn ($parent) => $parent->where('nama_lokasi', 'like', "%{$keyword}%"));
                });
            })
            ->when($request->filled('jenis'), fn ($query) => $query->where('jenis_lokasi', $request->jenis))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status));

        $lokasi = match ($request->get('sort')) {
            'name_desc' => $lokasi->orderByDesc('nama_lokasi'),
            'latest' => $lokasi->latest('created_at'),
            'oldest' => $lokasi->oldest('created_at'),
            default => $lokasi->orderBy('nama_lokasi'),
        };

        $lokasi = $lokasi->paginate(10)->withQueryString();
        $lokasiInduk = Lokasi::orderBy('nama_lokasi')->get();
        $jenisLokasi = Lokasi::whereNotNull('jenis_lokasi')->distinct()->orderBy('jenis_lokasi')->pluck('jenis_lokasi');

        return view('admin.data.data-lokasi', compact('lokasi', 'lokasiInduk', 'jenisLokasi'));
    }

    public function create()
    {
        return redirect()->route('admin.lokasi.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_lokasi' => ['required', 'string', 'max:50', 'unique:lokasi,kode_lokasi'],
            'nama_lokasi' => ['required', 'string', 'max:255'],
            'jenis_lokasi' => ['required', 'string', 'max:50'],
            'parent_id' => ['nullable', 'integer', 'exists:lokasi,id_lokasi'],
            'keterangan' => ['nullable', 'string'],
            'status' => ['required', 'string', Rule::in(['aktif', 'nonaktif'])],
        ]);

        Lokasi::create($data);
        return redirect()->route('admin.lokasi.index')->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function edit(Lokasi $lokasi)
    {
        $lokasiInduk = Lokasi::where('id_lokasi', '!=', $lokasi->id_lokasi)->orderBy('nama_lokasi')->get();
        return view('admin.data.data-lokasi-edit', compact('lokasi', 'lokasiInduk'));
    }

    public function update(Request $request, Lokasi $lokasi)
    {
        $data = $request->validate([
            'kode_lokasi' => ['required', 'string', 'max:50', Rule::unique('lokasi', 'kode_lokasi')->ignore($lokasi->id_lokasi, 'id_lokasi')],
            'nama_lokasi' => ['required', 'string', 'max:255'],
            'jenis_lokasi' => ['required', 'string', 'max:50'],
            'parent_id' => ['nullable', 'integer', 'exists:lokasi,id_lokasi'],
            'keterangan' => ['nullable', 'string'],
            'status' => ['required', 'string', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $parentId = $data['parent_id'] !== null ? (int) $data['parent_id'] : null;

        if ($parentId === (int) $lokasi->id_lokasi) {
            return back()->withInput()->withErrors(['parent_id' => 'Lokasi induk tidak boleh sama dengan lokasi itu sendiri.'])->with('modal', 'm-lokasi-edit');
        }

        if ($parentId !== null) {
            $ancestorId = $parentId;
            $visited = [];

            while ($ancestorId !== null) {
                if (isset($visited[$ancestorId]) || $ancestorId === (int) $lokasi->id_lokasi) {
                    return back()->withInput()->withErrors(['parent_id' => 'Pemilihan lokasi induk membentuk hubungan melingkar.'])->with('modal', 'm-lokasi-edit');
                }

                $visited[$ancestorId] = true;
                $ancestorId = Lokasi::where('id_lokasi', $ancestorId)->value('parent_id');
            }
        }

        $lokasi->update([
            'kode_lokasi' => $data['kode_lokasi'],
            'nama_lokasi' => $data['nama_lokasi'],
            'jenis_lokasi' => $data['jenis_lokasi'],
            'parent_id' => $parentId,
            'keterangan' => $data['keterangan'] ?? null,
            'status' => $data['status'],
        ]);
        return redirect()->route('admin.lokasi.index')->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Lokasi $lokasi)
    {
        if ($lokasi->children()->exists() || $lokasi->sarana()->exists()) {
            return redirect()->route('admin.lokasi.index')
                ->with('warning', 'Lokasi masih digunakan oleh lokasi turunan atau data sarana dan tidak dapat dihapus.');
        }

        try {
            $lokasi->delete();
        } catch (QueryException) {
            return redirect()->route('admin.lokasi.index')
                ->with('error', 'Data lokasi gagal dihapus karena masih digunakan data lain.');
        }
        return redirect()->route('admin.lokasi.index')->with('success', 'Lokasi berhasil dihapus.');
    }
}
