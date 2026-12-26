<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $siswa = Siswa::with('user')
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = trim($request->q);
                $query->where(function ($search) use ($keyword) {
                    $search->where('nis', 'like', "%{$keyword}%")
                        ->orWhere('nama', 'like', "%{$keyword}%")
                        ->orWhere('kelas', 'like', "%{$keyword}%")
                        ->orWhereHas('user', fn ($user) => $user->where('email', 'like', "%{$keyword}%"));
                });
            })
            ->when($request->filled('kelas'), fn ($query) => $query->where('kelas', $request->kelas));

        $siswa = match ($request->get('sort')) {
            'nis_asc' => $siswa->orderBy('nis'),
            'nis_desc' => $siswa->orderByDesc('nis'),
            'name_desc' => $siswa->orderByDesc('nama'),
            default => $siswa->orderBy('nama'),
        };

        $siswa = $siswa->paginate(10)->withQueryString();
        $kelas = Siswa::whereNotNull('kelas')->distinct()->orderBy('kelas')->pluck('kelas');
        $view = request()->routeIs('petugas.*')
            ? 'petugas.data-siswa'
            : 'admin.data.data-siswa';

        return view($view, compact('siswa', 'kelas'));
    }

    public function create()
    {
        return redirect()->route($this->studentIndexRouteName());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nis' => ['required', 'string', 'max:30', 'unique:siswa,nis'],
            'nama' => ['required', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'tgllahir' => ['nullable', 'date'],
            'kelas' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8'],
            'status' => ['required', 'string', Rule::in(['aktif', 'nonaktif'])],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'nama' => $data['nama'],
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'siswa',
                'status' => $data['status'],
            ]);

            Siswa::create([
                'nis' => $data['nis'],
                'nama' => $data['nama'],
                'telepon' => $data['telepon'] ?? null,
                'tgllahir' => $data['tgllahir'] ?? null,
                'kelas' => $data['kelas'] ?? null,
                'password' => Hash::make($data['password']),
                'id_user' => $user->id_user,
                'status' => $data['status'],
            ]);
        });

        return redirect()->route($this->studentIndexRouteName())
            ->with('success', 'Data siswa dan akun berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa)
    {
        $siswa->load('user');
        $view = request()->routeIs('petugas.*')
            ? 'petugas.data-siswa-edit'
            : 'admin.data.data-siswa-edit';

        return view($view, compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'tgllahir' => ['nullable', 'date'],
            'kelas' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore(optional($siswa->user)->id_user, 'id_user')],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore(optional($siswa->user)->id_user, 'id_user')],
            'password' => ['nullable', 'string', 'min:8'],
            'status' => ['required', 'string', Rule::in(['aktif', 'nonaktif'])],
        ]);

        DB::transaction(function () use ($data, $siswa) {
            $user = $siswa->user;

            if (!$user) {
                $user = User::create([
                    'nama' => $data['nama'],
                    'username' => $data['username'],
                    'email' => $data['email'],
                    'password' => $data['password'] ?: \Illuminate\Support\Str::random(32),
                    'role' => 'siswa',
                    'status' => $data['status'],
                ]);
            } else {
                $userData = [
                    'nama' => $data['nama'],
                    'username' => $data['username'],
                    'email' => $data['email'],
                    'role' => 'siswa',
                    'status' => $data['status'],
                ];
                if (!empty($data['password'])) {
                    $userData['password'] = $data['password'];
                }
                $user->update($userData);
            }

            $siswaData = [
                'nama' => $data['nama'],
                'telepon' => $data['telepon'] ?? null,
                'tgllahir' => $data['tgllahir'] ?? null,
                'kelas' => $data['kelas'] ?? null,
                'id_user' => $user->id_user,
                'status' => $data['status'],
            ];
            if (!empty($data['password'])) {
                $siswaData['password'] = Hash::make($data['password']);
            }
            $siswa->update($siswaData);
        });

        return redirect()->route($this->studentIndexRouteName())
            ->with('success', 'Data siswa dan akun berhasil diperbarui.');
    }

    private function studentIndexRouteName(): string
    {
        return request()->routeIs('petugas.*')
            ? 'petugas.data-siswa.index'
            : 'admin.data-siswa.index';
    }

    public function destroy(Siswa $siswa)
    {
        try {
            DB::transaction(function () use ($siswa) {
                $user = $siswa->user;
                $siswa->delete();
                if ($user) {
                    $user->delete();
                }
            });
        } catch (QueryException) {
            return redirect()->route($this->studentIndexRouteName())
                ->with('error', 'Data siswa gagal dihapus karena masih digunakan data pengaduan atau tabel lain.');
        }

        return redirect()->route($this->studentIndexRouteName())
            ->with('success', 'Data siswa dan akun berhasil dihapus.');
    }
}
