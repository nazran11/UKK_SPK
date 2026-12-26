<?php

namespace App\Http\Controllers;

use App\Models\Petugas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class PetugasController extends Controller
{
    public function index(Request $request)
    {
        $petugas = Petugas::with('user')
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = trim($request->q);
                $query->where(function ($search) use ($keyword) {
                    $search->where('nama', 'like', "%{$keyword}%")
                        ->orWhere('username', 'like', "%{$keyword}%")
                        ->orWhere('telepon', 'like', "%{$keyword}%")
                        ->orWhere('hak', 'like', "%{$keyword}%")
                        ->orWhereHas('user', fn ($user) => $user->where('email', 'like', "%{$keyword}%"));
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where(function ($status) use ($request) {
                    $status->where('status', $request->status)
                        ->orWhereHas('user', fn ($user) => $user->where('status', $request->status));
                });
            })
            ->when($request->filled('hak'), fn ($query) => $query->where('hak', $request->hak));

        $petugas = match ($request->get('sort')) {
            'name_desc' => $petugas->orderByDesc('nama'),
            'oldest' => $petugas->oldest('created_at'),
            'latest' => $petugas->latest('created_at'),
            default => $petugas->orderBy('nama'),
        };

        $petugas = $petugas->paginate(10)->withQueryString();
        $hakOptions = Petugas::whereNotNull('hak')->distinct()->orderBy('hak')->pluck('hak');

        return view('admin.data.data-petugas', compact('petugas', 'hakOptions'));
    }

    public function create()
    {
        return redirect()->route('admin.data-petugas.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'username' => ['required', 'string', 'max:255', 'unique:admin,username', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'hak' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'string', Rule::in(['aktif', 'nonaktif'])],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'nama' => $data['nama'],
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'petugas',
                'status' => $data['status'],
            ]);

            Petugas::create([
                'nama' => $data['nama'],
                'telepon' => $data['telepon'] ?? null,
                'username' => $data['username'],
                'password' => $data['password'],
                'hak' => $data['hak'] ?? null,
                'id_user' => $user->id_user,
                'status' => $data['status'],
            ]);
        });

        return redirect()->route('admin.data-petugas.index')->with('success', 'Data petugas dan akun berhasil ditambahkan.');
    }

    public function edit(Petugas $petuga)
    {
        $petuga->load('user');
        return view('admin.data.data-petugas-edit', ['petugas' => $petuga]);
    }

    public function update(Request $request, Petugas $petuga)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'username' => ['required', 'string', 'max:255', Rule::unique('admin', 'username')->ignore($petuga->idpetugas, 'idpetugas'), Rule::unique('users', 'username')->ignore(optional($petuga->user)->id_user, 'id_user')],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore(optional($petuga->user)->id_user, 'id_user')],
            'password' => ['nullable', 'string', 'min:8'],
            'hak' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'string', Rule::in(['aktif', 'nonaktif'])],
        ]);

        DB::transaction(function () use ($data, $petuga) {
            $user = $petuga->user;

            if (!$user) {
                $user = User::create([
                    'nama' => $data['nama'],
                    'username' => $data['username'],
                    'email' => $data['email'],
                    'password' => $data['password'] ?: 'Password123',
                    'role' => 'petugas',
                    'status' => $data['status'],
                ]);
            } else {
                $userData = [
                    'nama' => $data['nama'],
                    'username' => $data['username'],
                    'email' => $data['email'],
                    'role' => 'petugas',
                    'status' => $data['status'],
                ];
                if (!empty($data['password'])) {
                    $userData['password'] = $data['password'];
                }
                $user->update($userData);
            }

            $petugaData = [
                'nama' => $data['nama'],
                'telepon' => $data['telepon'] ?? null,
                'username' => $data['username'],
                'hak' => $data['hak'] ?? null,
                'id_user' => $user->id_user,
                'status' => $data['status'],
            ];
            if (!empty($data['password'])) {
                $petugaData['password'] = $data['password'];
            }
            $petuga->update($petugaData);
        });

        return redirect()->route('admin.data-petugas.index')->with('success', 'Data petugas dan akun berhasil diperbarui.');
    }

    public function destroy(Petugas $petuga)
    {
        try {
            DB::transaction(function () use ($petuga) {
                $user = $petuga->user;
                $petuga->delete();
                if ($user) {
                    $user->delete();
                }
            });
        } catch (QueryException) {
            return redirect()->route('admin.data-petugas.index')->with('error', 'Data petugas gagal dihapus karena masih digunakan data pengaduan atau tabel lain.');
        }

        return redirect()->route('admin.data-petugas.index')->with('success', 'Data petugas dan akun berhasil dihapus.');
    }
}
