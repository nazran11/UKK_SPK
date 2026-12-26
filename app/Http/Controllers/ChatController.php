<?php

namespace App\Http\Controllers;

use App\Events\ComplaintMessageSent;
use App\Models\InputAspirasi;
use App\Models\PengaduanConversation;
use App\Models\PengaduanMessage;
use App\Models\Petugas;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $conversations = $this->authorizedConversations($request)
            ->with(['report.siswa.user', 'report.aspirasi.petugas.user', 'messages.user'])
            ->latest('updated_at')
            ->get();

        $selected = $conversations->first();
        return view('transaksi.percakapan', compact('conversations', 'selected'));
    }

    public function reportChat(Request $request, InputAspirasi $pengaduan)
    {
        $conversation = $pengaduan->conversation ?: PengaduanConversation::create(['idpelaporan' => $pengaduan->idPelaporan]);
        $this->authorizeConversation($request, $conversation);
        return redirect()->route('chat.show', $conversation);
    }

    public function show(Request $request, PengaduanConversation $conversation)
    {
        $this->authorizeConversation($request, $conversation);
        if ($request->user()->role !== 'admin') {
            PengaduanMessage::where('id_conversation', $conversation->id_conversation)
                ->where('id_user', '!=', $request->user()->id_user)
                ->whereNull('dibaca_at')
                ->update(['dibaca_at' => now()]);
        }

        $conversation->load(['report.siswa.user', 'report.aspirasi.petugas.user', 'messages.user']);

        $conversations = $this->authorizedConversations($request)
            ->with(['report.siswa.user', 'report.aspirasi.petugas.user', 'messages.user'])
            ->latest('updated_at')
            ->get();

        $selected = $conversation;
        return view('transaksi.percakapan', compact('conversations', 'selected'));
    }

    public function messages(Request $request, PengaduanConversation $conversation)
    {
        $this->authorizeConversation($request, $conversation);

        $messages = $conversation->messages()
            ->with('user')
            ->orderBy('created_at')
            ->orderBy('id_message')
            ->get()
            ->map(fn ($message) => [
            'id' => $message->id_message,
            'sender_id' => $message->id_user,
            'sender_name' => $message->user->nama ?: $message->user->username,
            'sender_role' => $message->user->role,
            'message' => $message->pesan,
            'read' => (bool) $message->dibaca_at,
            'time' => $message->created_at?->format('H:i'),
            'date' => $message->created_at?->format('Y-m-d'),
        ]);

        return response()->json(['messages' => $messages]);
    }

    public function send(Request $request, PengaduanConversation $conversation)
    {
        $this->authorizeConversation($request, $conversation);
        abort_if($request->user()->role === 'admin', 403, 'Admin hanya dapat memantau percakapan.');

        $request->validate(['pesan' => ['required', 'string', 'max:2000']]);

        $message = PengaduanMessage::create([
            'id_conversation' => $conversation->id_conversation,
            'id_user' => $request->user()->id_user,
            'pesan' => trim($request->pesan),
        ]);

        $conversation->touch();
        $message->load('user');

        broadcast(new ComplaintMessageSent($message))->toOthers();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => [
                    'id' => $message->id_message,
                    'sender_id' => $message->id_user,
                    'sender_name' => $message->user->nama ?: $message->user->username,
                    'sender_role' => $message->user->role,
                    'message' => $message->pesan,
                    'read' => false,
                    'time' => $message->created_at?->format('H:i'),
                    'date' => $message->created_at?->format('Y-m-d'),
                ],
            ]);
        }

        return back()->with('success', 'Pesan berhasil dikirim.');
    }

    private function authorizedConversations(Request $request)
    {
        $query = PengaduanConversation::query();
        $role = $request->user()->role;

        if ($role === 'admin') {
            return $query;
        }

        if ($role === 'siswa') {
            $siswa = $request->user()->siswa;
            $query->whereHas('report', fn ($report) => $report->where('nis', $siswa?->nis));
        } elseif ($role === 'petugas') {
            $petugas = Petugas::where('id_user', $request->user()->id_user)->first();
            abort_if(!$petugas, 403, 'Akun ini belum terhubung dengan data petugas.');
            $query->whereHas('report.aspirasi', fn ($aspirasi) => $aspirasi->where('idpetugas', $petugas->idpetugas));
        } else {
            abort(403);
        }

        return $query;
    }

    private function authorizeConversation(Request $request, PengaduanConversation $conversation): void
    {
        $user = $request->user();

        if ($user->role === 'admin') return;

        if ($user->role === 'siswa') {
            $conversation->loadMissing('report');
            abort_if($conversation->report->nis !== $user->siswa?->nis, 403, 'Percakapan tidak milik siswa ini.');
            return;
        }

        if ($user->role === 'petugas') {
            $conversation->loadMissing('report.aspirasi');
            $petugas = Petugas::where('id_user', $user->id_user)->first();
            abort_unless($petugas && $conversation->report && $conversation->report->aspirasi, 403, 'Percakapan tidak tersedia untuk petugas ini.');
            abort_if((int) $conversation->report->aspirasi->idpetugas !== (int) $petugas->idpetugas, 403, 'Percakapan tidak ditugaskan kepada petugas ini.');
            return;
        }

        abort(403);
    }
}
