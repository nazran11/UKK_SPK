@extends('layouts.app')
@section('title','Detail Pengaduan')@section('role','siswa')@section('role_label','Siswa')@section('crumb','Pengaduan Saya / Detail')@section('name',Auth::user()->nama ?: Auth::user()->username)@section('initial',strtoupper(substr(Auth::user()->username,0,1)))
@push('styles')<link rel="stylesheet" href="{{ asset('css/utama.css') }}"><link rel="stylesheet" href="{{ asset('css/halaman-peran.css') }}">@endpush
@section('content')
@php
  $aspirasi = $pengaduan->aspirasi;
  $status = $aspirasi->status ?? 'baru';
  $buktiList = $pengaduan->lampiran->map(fn ($item) => ['url' => $item->url_tampilan, 'nama' => $item->nama_file])->filter(fn ($item) => $item['url'])->values();
  if ($buktiList->isEmpty() && $pengaduan->foto_bukti_url) $buktiList->push(['url' => $pengaduan->foto_bukti_url, 'nama' => 'Foto bukti']);
@endphp
<div class="master-page role-page role-detail">
  <div class="ph"><div><h1>{{ $pengaduan->judul ?: 'Detail pengaduan' }}</h1><p>{{ $pengaduan->nomor_pengaduan ?: 'PGD-'.$pengaduan->idPelaporan }}</p></div><span class="badge {{ $status==='selesai'?'o':($status==='ditolak'?'b':'w') }}">{{ str_replace('_',' ',ucfirst($status)) }}</span></div>
  <div class="role-detail-grid">
    <section class="card role-info-card"><h2>Informasi pengaduan</h2><dl><div><dt>Lokasi</dt><dd>{{ $pengaduan->Lokasi }}</dd></div><div><dt>Kategori</dt><dd>{{ $pengaduan->kategori->ket_kategori ?? '-' }}</dd></div><div><dt>Tanggal</dt><dd>{{ $pengaduan->created_at?->format('d/m/Y H:i') }}</dd></div><div><dt>Petugas</dt><dd>{{ $aspirasi->petugas->nama ?? 'Belum ditugaskan' }}</dd></div></dl></section>
    <section class="card role-info-card"><h2>Deskripsi</h2><p class="role-description">{{ $pengaduan->Ket }}</p>@if($buktiList->isNotEmpty())<div class="attachment-gallery">@foreach($buktiList as $item)<figure><x-gambar :src="$item['url']" alt="Foto bukti pengaduan"/><figcaption>{{ $item['nama'] }}</figcaption></figure>@endforeach</div>@else<x-gambar missing="Belum ada foto bukti"/>@endif</section>
  </div>
  <section class="card role-timeline-card"><h2>Riwayat proses</h2><div class="role-timeline">@forelse($pengaduan->history->sortBy('created_at') as $item)<article><span class="role-timeline-dot"></span><div><b>{{ $item->aktivitas }}</b><small>{{ $item->created_at?->format('d/m/Y H:i') }}</small><p>{{ $item->keterangan ?: '-' }}</p></div></article>@empty<div class="empty"><b>Belum ada riwayat</b></div>@endforelse</div></section>
  <div class="role-actions"><a class="btn out" href="{{ route('siswa.pengaduan.daftar') }}">Kembali</a>@if($pengaduan->conversation)<a class="btn" href="{{ route('chat.show',$pengaduan->conversation) }}">Buka percakapan</a>@endif</div>
</div>
@endsection
