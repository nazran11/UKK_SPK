<?php

namespace App\Http\Controllers;

use App\Helpers\LogHelper;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        return view('auth.masuk');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $login = trim($request->login);

        $user = User::whereRaw('LOWER(username) = ?', [strtolower($login)])
            ->orWhereRaw('LOWER(email) = ?', [strtolower($login)])
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            LogHelper::record('Login gagal: username/email atau password tidak sesuai.');
            throw ValidationException::withMessages([
                'login' => 'Username, email, atau password tidak sesuai.',
            ]);
        }

        if ($user->status !== 'aktif') {
            LogHelper::record('Login gagal: akun dinonaktifkan.');
            throw ValidationException::withMessages([
                'login' => 'Akun kamu sedang dinonaktifkan.',
            ]);
        }

        if (!in_array($user->role, ['admin', 'petugas', 'siswa'], true)) {
            LogHelper::record('Login gagal: role akun tidak dikenali.');
            throw ValidationException::withMessages([
                'login' => 'Role akun tidak dikenali.',
            ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        LogHelper::record(ucfirst($user->role) . ' login berhasil.');

        return $this->redirectByRole($user->role)
            ->with('login_success', 'Anda berhasil masuk ke sistem sebagai ' . ucfirst($user->role) . '.');
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'petugas' => redirect()->route('petugas.dashboard'),
            'siswa' => redirect()->route('siswa.dashboard'),
            default => abort(403),
        };
    }

    public function sendPasswordResetLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $status = Password::sendResetLink(['email' => $request->email]);

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', 'Tautan reset kata sandi telah dikirim bila akun ditemukan.');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => 'Email tidak terdaftar atau tautan reset belum dapat dikirim.']);
    }

    public function showPasswordResetForm(Request $request, string $token)
    {
        return view('auth.atur-ulang-kata-sandi', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Kata sandi berhasil diperbarui. Silakan masuk kembali.');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => 'Token reset tidak valid atau sudah kedaluwarsa.']);
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        $role = ucfirst(strtolower((string) ($user?->role ?? 'Pengguna')));
        LogHelper::record($role . ' logout dari aplikasi.');
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('logout_success', 'Anda berhasil keluar dari akun.')
            ->withHeaders([
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]);
    }
}
