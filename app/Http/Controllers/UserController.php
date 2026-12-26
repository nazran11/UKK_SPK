<?php

namespace App\Http\Controllers;

use App\Helpers\LogHelper;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = trim($request->q);
                $query->where(function ($search) use ($keyword) {
                    $search->where('username', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%")
                        ->orWhere('nama', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->role))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status));

        $users = match ($request->get('sort')) {
            'oldest' => $users->oldest('created_at'),
            'name_asc' => $users->orderBy('nama')->orderBy('username'),
            'name_desc' => $users->orderByDesc('nama')->orderByDesc('username'),
            default => $users->latest('created_at'),
        };

        $users = $users->paginate(10)->withQueryString();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'html' => view('admin.data.partials.data-pengguna-table', compact('users'))->render(),
                'summary' => 'Menampilkan ' . ($users->firstItem() ?: 0) . ' sampai ' . ($users->lastItem() ?: 0) . ' dari ' . $users->total() . ' pengguna',
                'total' => $users->total(),
                'stats' => [
                    'total' => User::count(),
                    'aktif' => User::where('status', 'aktif')->count(),
                    'admin_petugas' => User::whereIn('role', ['admin', 'petugas'])->count(),
                    'admin' => User::where('role', 'admin')->count(),
                    'petugas' => User::where('role', 'petugas')->count(),
                    'siswa' => User::where('role', 'siswa')->count(),
                ],
            ]);
        }

        $stats = [
            'total' => User::count(),
            'aktif' => User::where('status', 'aktif')->count(),
            'admin_petugas' => User::whereIn('role', ['admin', 'petugas'])->count(),
            'admin' => User::where('role', 'admin')->count(),
            'petugas' => User::where('role', 'petugas')->count(),
            'siswa' => User::where('role', 'siswa')->count(),
        ];

        return view('admin.data.data-pengguna', compact('users', 'stats'));
    }

    public function create()
    {
        return redirect()->route('admin.data-pengguna.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['nullable', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'string', Rule::in(['admin', 'petugas', 'siswa'])],
            'status' => ['required', 'string', Rule::in(['aktif', 'nonaktif'])],
        ]);

        User::create($data);

        return redirect()->route('admin.data-pengguna.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $pengguna)
    {
        return view('admin.data.data-pengguna-edit', compact('pengguna'));
    }

    public function update(Request $request, User $pengguna)
    {
        $data = $request->validate([
            'nama' => ['nullable', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($pengguna->id_user, 'id_user')],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pengguna->id_user, 'id_user')],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', 'string', Rule::in(['admin', 'petugas', 'siswa'])],
            'status' => ['required', 'string', Rule::in(['aktif', 'nonaktif'])],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $pengguna->update($data);

        return redirect()->route('admin.data-pengguna.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function toggleStatus(Request $request, User $pengguna)
    {
        $data = $request->validate([
            'status' => ['required', 'string', Rule::in(['aktif', 'nonaktif'])],
        ]);

        if (Auth::id() === $pengguna->id_user && $data['status'] === 'nonaktif') {
            return response()->json([
                'ok' => false,
                'message' => 'Akun yang sedang digunakan tidak dapat dinonaktifkan.',
            ], 422);
        }

        $blockedMessage = null;
        DB::transaction(function () use ($pengguna, $data, &$blockedMessage) {
            $user = User::where('id_user', $pengguna->id_user)
                ->lockForUpdate()
                ->firstOrFail();

            if ($user->role === 'admin' && $data['status'] === 'nonaktif' && $user->status === 'aktif') {
                $activeAdmins = User::where('role', 'admin')
                    ->where('status', 'aktif')
                    ->orderBy('id_user')
                    ->lockForUpdate()
                    ->get(['id_user']);

                if ($activeAdmins->count() <= 1) {
                    $blockedMessage = 'Admin aktif terakhir tidak dapat dinonaktifkan.';
                    return;
                }
            }

            $user->update(['status' => $data['status']]);
            $pengguna->refresh();
            $label = $data['status'] === 'aktif' ? 'mengaktifkan' : 'menonaktifkan';
            LogHelper::record('Admin ' . $label . ' akun pengguna ' . $user->username . '.');
        });

        if ($blockedMessage) {
            return response()->json(['ok' => false, 'message' => $blockedMessage], 422);
        }

        return response()->json([
            'ok' => true,
            'status' => $pengguna->status,
            'message' => $pengguna->status === 'aktif'
                ? 'Akun pengguna berhasil diaktifkan.'
                : 'Akun pengguna berhasil dinonaktifkan.',
            'stats' => [
                'total' => User::count(),
                'aktif' => User::where('status', 'aktif')->count(),
                'admin_petugas' => User::whereIn('role', ['admin', 'petugas'])->count(),
                'admin' => User::where('role', 'admin')->count(),
                'petugas' => User::where('role', 'petugas')->count(),
                'siswa' => User::where('role', 'siswa')->count(),
            ],
        ]);
    }

    public function destroy(User $pengguna)
    {
        if (Auth::id() === $pengguna->id_user) {
            return redirect()->route('admin.data-pengguna.index')
                ->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        try {
            $pengguna->delete();
        } catch (QueryException) {
            return redirect()->route('admin.data-pengguna.index')
                ->with('error', 'Data pengguna gagal dihapus karena masih digunakan data lain.');
        }

        return redirect()->route('admin.data-pengguna.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
