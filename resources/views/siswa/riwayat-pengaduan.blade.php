@extends('layouts.app')
@section('title','Riwayat Pengaduan')@section('role','siswa')@section('role_label','Siswa')@section('crumb','Riwayat Pengaduan')@section('name',Auth::user()->nama ?: Auth::user()->username)@section('initial',strtoupper(substr(Auth::user()->username,0,1)))
@push('styles')<link rel="stylesheet" href="{{ asset('css/utama.css') }}"><link rel="stylesheet" href="{{ asset('css/halaman-peran.css') }}">@endpush
@section('content')
<div class="master-page role-page"><div class="ph"><div><h1>Riwayat pengaduan</h1><p>Aktivitas dan perubahan status laporan Anda.</p></div></div><div class="card role-history-card"><div class="role-timeline">@forelse($history as $item)<article><span class="role-timeline-dot"></span><div><b>{{ $item->aktivitas }}</b><small>{{ $item->created_at?->format('d/m/Y H:i') }}</small><p>{{ $item->keterangan ?: '-' }}</p></div></article>@empty<div class="empty"><b>Belum ada riwayat</b></div>@endforelse</div>@if($history->hasPages())<div class="master-pagination">{{ $history->links() }}</div>@endif</div></div>
@endsection
