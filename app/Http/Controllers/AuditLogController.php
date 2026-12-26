<?php

namespace App\Http\Controllers;

use App\Models\LogActivity;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = LogActivity::query()
            ->with('user')
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = trim($request->q);
                $query->where(function ($search) use ($keyword) {
                    $search->where('subject', 'like', "%{$keyword}%")
                        ->orWhere('url', 'like', "%{$keyword}%")
                        ->orWhere('ip_address', 'like', "%{$keyword}%")
                        ->orWhereHas('user', fn ($user) => $user->where('username', 'like', "%{$keyword}%")
                            ->orWhere('email', 'like', "%{$keyword}%"));
                });
            })
            ->when($request->filled('role'), fn ($query) => $query->whereHas('user', fn ($user) => $user->where('role', $request->role)))
            ->when($request->filled('jenis'), function ($query) use ($request) {
                $jenis = strtolower($request->jenis);
                $query->where(function ($search) use ($jenis) {
                    if ($jenis === 'login') $search->where('subject', 'like', '%login%');
                    elseif ($jenis === 'logout') $search->where('subject', 'like', '%logout%');
                    elseif ($jenis === 'create') $search->where('subject', 'like', '%menambah%')->orWhere('subject', 'like', '%membuat%');
                    elseif ($jenis === 'update') $search->where('subject', 'like', '%memperbarui%')->orWhere('subject', 'like', '%diperbarui%');
                    elseif ($jenis === 'delete') $search->where('subject', 'like', '%menghapus%')->orWhere('subject', 'like', '%dihapus%');
                });
            })
            ->when($request->filled('tanggal'), fn ($query) => $query->whereDate('created_at', $request->tanggal))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.audit.index', compact('logs'));
    }
}
