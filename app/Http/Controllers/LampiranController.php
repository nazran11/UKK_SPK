<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\InputAspirasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LampiranController extends Controller
{
    public function tampilkan(Request $request, string $path)
    {
        $segments = explode('/', $path);
        abort_if(
            $path === ''
                || str_contains($path, "\\")
                || str_contains($path, "\0")
                || in_array('', $segments, true)
                || in_array('.', $segments, true)
                || in_array('..', $segments, true),
            404
        );

        $disk = Storage::disk('public');
        abort_unless($disk->exists($path), 404);

        if (str_starts_with($path, 'avatars/')) {
            $content = $disk->get($path);
            $mimeType = (new \finfo(FILEINFO_MIME_TYPE))->buffer($content);

            return response($content, 200, [
                'Content-Type' => $mimeType ?: 'application/octet-stream',
                'Content-Length' => strlen($content),
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ]);
        }

        $user = $request->user();
        $report = InputAspirasi::with('aspirasi')->where(function ($query) use ($path) {
            $query->where('foto_bukti', $path)
                ->orWhereHas('lampiran', fn ($attachment) => $attachment->where('jalur_file', $path));
        })->first();

        if (!$report) {
            $handling = Aspirasi::with('inputAspirasi')->where(function ($query) use ($path) {
                $query->where('foto_sebelum', $path)
                    ->orWhere('foto_sesudah', $path)
                    ->orWhereHas('lampiran', fn ($attachment) => $attachment->where('jalur_file', $path));
            })->first();
            $report = $handling?->inputAspirasi;
        }

        abort_unless($report !== null, 404);

        $role = strtolower(trim((string) $user->role));
        if ($role === 'siswa') {
            $studentNis = trim((string) $user->siswa?->nis);
            $reportNis = trim((string) $report->nis);
            abort_unless($studentNis !== '' && $reportNis !== '' && hash_equals($reportNis, $studentNis), 403);
        } elseif ($role === 'petugas') {
            $assignedPetugasId = $report->aspirasi?->idpetugas;
            $userPetugasId = $user->petugas?->idpetugas;
            abort_unless(
                $assignedPetugasId !== null
                    && $userPetugasId !== null
                    && (string) $assignedPetugasId === (string) $userPetugasId,
                403
            );
        } elseif ($role !== 'admin') {
            abort(403);
        }

        $content = $disk->get($path);
        $mimeType = (new \finfo(FILEINFO_MIME_TYPE))->buffer($content);

        if (ob_get_level() > 0 && ob_get_contents() === "\n") {
            ob_clean();
        }

        return response($content, 200, [
            'Content-Type' => $mimeType ?: 'application/octet-stream',
            'Content-Length' => strlen($content),
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
