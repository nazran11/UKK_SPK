<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $kategori = Kategori::withCount('sarana')
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = trim($request->q);
                $query->where(function ($search) use ($keyword) {
                    $search->where('kode_kategori', 'like', "%{$keyword}%")
                        ->orWhere('ket_kategori', 'like', "%{$keyword}%")
                        ->orWhere('deskripsi', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status));

        $kategori = match ($request->get('sort')) {
            'name_desc' => $kategori->orderByDesc('ket_kategori'),
            'oldest' => $kategori->oldest('created_at'),
            'latest' => $kategori->latest('created_at'),
            default => $kategori->orderBy('ket_kategori'),
        };

        $kategori = $kategori->paginate(10)->withQueryString();
        return view('admin.data.data-kategori-sarana', compact('kategori'));
    }

    public function create()
    {
        return redirect()->route('admin.kategori-sarana.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_kategori' => ['nullable', 'string', 'max:50', 'unique:kategori,kode_kategori'],
            'ket_kategori' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'string', Rule::in(['aktif', 'nonaktif'])],
        ]);

        Kategori::create($data);
        return redirect()->route('admin.kategori-sarana.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.data.data-kategori-sarana-edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $data = $request->validate([
            'kode_kategori' => ['nullable', 'string', 'max:50', Rule::unique('kategori', 'kode_kategori')->ignore($kategori->idkategori, 'idkategori')],
            'ket_kategori' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'string', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $kategori->update($data);
        return redirect()->route('admin.kategori-sarana.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->sarana()->exists()) {
            return redirect()->route('admin.kategori-sarana.index')
                ->with('warning', 'Kategori masih digunakan oleh data sarana dan tidak dapat dihapus.');
        }

        try {
            $kategori->delete();
        } catch (QueryException) {
            return redirect()->route('admin.kategori-sarana.index')->with('error', 'Kategori gagal dihapus karena masih digunakan data lain.');
        }
        return redirect()->route('admin.kategori-sarana.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
