<?php

use App\Models\PengaduanConversation;
use App\Models\Petugas;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('complaint.{conversationId}', function ($user, $conversationId) {
    $conversation = PengaduanConversation::with('report.aspirasi')->find($conversationId);
    if (!$conversation) return false;

    if ($user->role === 'admin') return true;

    if ($user->role === 'siswa') {
        return $conversation->report->nis === $user->siswa?->nis;
    }

    if ($user->role === 'petugas') {
        $petugas = Petugas::where('id_user', $user->id_user)->first();
        return (int) $conversation->report->aspirasi?->idpetugas === (int) $petugas?->idpetugas;
    }

    return false;
});
