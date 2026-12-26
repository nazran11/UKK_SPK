<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        $profileName = trim((string) ($user->nama ?: $user->username));

        if ($user->role === 'siswa' && $user->siswa) {
            $profileName = trim((string) ($user->siswa->nama ?: $profileName));
        } elseif ($user->role === 'petugas' && $user->petugas) {
            $profileName = trim((string) ($user->petugas->nama ?: $profileName));
        }

        return view('profil.ubah', compact('user', 'profileName'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = $request->user();
        $oldAvatar = $user->avatar;
        $newAvatar = null;

        if ($request->hasFile('avatar')) {
            $newAvatar = $request->file('avatar')->store('avatars', 'public');
            if (!$newAvatar) {
                return back()->withErrors(['avatar' => 'Foto profil gagal disimpan.'])->withInput();
            }
        }

        try {
            DB::transaction(function () use ($user, $validated, $newAvatar) {
                $user->nama = trim($validated['nama']);
                if ($newAvatar) {
                    $user->avatar = $newAvatar;
                }
                $user->save();

                if ($user->role === 'siswa' && $user->siswa) {
                    $user->siswa->nama = trim($validated['nama']);
                    $user->siswa->save();
                } elseif ($user->role === 'petugas' && $user->petugas) {
                    $user->petugas->nama = trim($validated['nama']);
                    $user->petugas->save();
                }
            });
        } catch (\Throwable $exception) {
            if ($newAvatar) {
                Storage::disk('public')->delete($newAvatar);
            }

            report($exception);
            return back()->withErrors(['nama' => 'Profil gagal diperbarui. Silakan coba kembali.'])->withInput();
        }

        if ($newAvatar && $oldAvatar && $oldAvatar !== $newAvatar && Storage::disk('public')->exists($oldAvatar)) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return back()->with('success', 'Nama dan foto profil berhasil diperbarui.');
    }
}