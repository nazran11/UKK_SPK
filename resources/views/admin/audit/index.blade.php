@extends('layouts.app')
@section('title','Audit Log Activity')
@section('role','admin')
@section('role_label','Admin')
@section('crumb','Audit Log Activity')
@section('initial', substr(Auth::user()->nama ?? Auth::user()->username, 0, 1))
@section('name', Auth::user()->nama ?? Auth::user()->username)

@push('styles')
<link rel="stylesheet" href="{{ asset('css/utama.css') }}">
<link rel="stylesheet" href="{{ asset('css/dataTables.bootstrap5.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/report-datatables.css') }}">
@endpush

@section('content')
<div class="master-page audit-page">
  <div class="ph"><div><h1>Audit Log Activity</h1><p>Riwayat penggunaan aplikasi seluruh role.</p></div></div>

  <form class="card master-filter-form audit-filter-form" method="GET" action="{{ route('admin.audit.index') }}">
    <div class="search-field"><input class="in" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, aktivitas, atau URL" aria-label="Cari aktivitas"></div>
    <select class="in" name="role" aria-label="Filter role"><option value="">Semua role</option>@foreach(['admin'=>'Admin','petugas'=>'Petugas','siswa'=>'Siswa'] as $value=>$label)<option value="{{ $value }}" @selected(request('role')==$value)>{{ $label }}</option>@endforeach</select>
    <select class="in" name="jenis" aria-label="Jenis aktivitas"><option value="">Semua jenis</option>@foreach(['login'=>'Login','logout'=>'Logout','create'=>'Penambahan','update'=>'Perubahan','delete'=>'Penghapusan'] as $value=>$label)<option value="{{ $value }}" @selected(request('jenis')==$value)>{{ $label }}</option>@endforeach</select>
    <input class="in" type="date" name="tanggal" value="{{ request('tanggal') }}" aria-label="Filter tanggal">
    <a class="btn out" href="{{ route('admin.audit.index') }}">Reset</a>
  </form>
  <p class="master-filter-summary">Menampilkan {{ $logs->count() }} dari {{ $logs->total() }} aktivitas</p>

  <div class="card master-data-card audit-table-card">
    <div class="tw"><table class="audit-table"><thead><tr><th>No.</th><th>Pengguna</th><th>Email</th><th>Role</th><th>Aktivitas</th><th>URL</th><th>Method</th><th>IP Address</th><th>Waktu</th><th></th></tr></thead><tbody>
      @forelse($logs as $index=>$log)
        @php
          $subject=strtolower($log->subject);
          $badge='neutral';
          if(str_contains($subject,'login gagal')) $badge='danger';
          elseif(str_contains($subject,'login')) $badge='success';
          elseif(str_contains($subject,'logout')) $badge='warning';
          elseif(str_contains($subject,'menambah')||str_contains($subject,'membuat')) $badge='success';
          elseif(str_contains($subject,'memperbarui')||str_contains($subject,'diperbarui')||str_contains($subject,'progres')) $badge='info';
          elseif(str_contains($subject,'menghapus')||str_contains($subject,'dihapus')) $badge='danger';
        @endphp
        <tr><td>{{ $logs->firstItem()+$index }}</td><td><b>{{ $log->user->nama ?? $log->user->username ?? 'Guest' }}</b></td><td>{{ $log->user->email ?? '-' }}</td><td>{{ $log->user ? ucfirst($log->user->role) : 'Guest' }}</td><td><span class="audit-badge {{ $badge }}">{{ $log->subject }}</span></td><td class="audit-url">{{ $log->url }}</td><td><span class="method-badge">{{ $log->method }}</span></td><td>{{ $log->ip_address ?: '-' }}</td><td>{{ $log->created_at?->format('d/m/Y H:i:s') }}</td><td><button type="button" class="master-icon-btn master-view" data-open="audit-{{ $log->id }}" title="Lihat detail" aria-label="Lihat detail"><svg class="i"><use href="#i-eye"/></svg></button></td></tr>
      @empty
        <tr><td colspan="10" class="audit-empty">Belum ada aktivitas yang tercatat.</td></tr>
      @endforelse
    </tbody></table></div>
    <div class="master-pagination">{{ $logs->links('vendor.pagination.audit') }}</div>
  </div>
</div>
@foreach($logs as $log)
<div class="ov" id="audit-{{ $log->id }}" role="dialog"><div class="md audit-detail-modal"><h3>Detail Aktivitas</h3><dl><dt>Pengguna</dt><dd>{{ $log->user->nama ?? $log->user->username ?? 'Guest' }}</dd><dt>Email</dt><dd>{{ $log->user->email ?? '-' }}</dd><dt>Role</dt><dd>{{ $log->user ? ucfirst($log->user->role) : 'Guest' }}</dd><dt>Aktivitas</dt><dd>{{ $log->subject }}</dd><dt>URL</dt><dd>{{ $log->url }}</dd><dt>Method</dt><dd>{{ $log->method }}</dd><dt>IP Address</dt><dd>{{ $log->ip_address ?: '-' }}</dd><dt>Browser/User Agent</dt><dd>{{ $log->agent ?: '-' }}</dd><dt>Waktu</dt><dd>{{ $log->created_at?->format('d/m/Y H:i:s') }}</dd></dl><div class="ac"><button type="button" class="btn out" data-close>Tutup</button></div></div></div>
@endforeach
@endsection
