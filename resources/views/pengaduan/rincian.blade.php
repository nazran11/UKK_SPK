@extends('layouts.app')
@section('title','Detail Pengaduan')@section('role','admin')@section('role_label','Admin')@section('crumb','Pengaduan / Detail')@section('name','Admin Sekolah')@section('initial','A')
@push('styles')<link rel="stylesheet" href="{{ asset('css/utama.css') }}"><link rel="stylesheet" href="{{ asset('css/pengaduan.css') }}">@endpush
@section('content')
@php
  $a = $pengaduan->aspirasi;
  $status = $a->status ?? 'baru';
  $buktiList = $pengaduan->lampiran->map(fn ($item) => ['url' => $item->url_tampilan, 'nama' => $item->nama_file])->filter(fn ($item) => $item['url'])->values();
  if ($buktiList->isEmpty() && $pengaduan->foto_bukti_url) $buktiList->push(['url' => $pengaduan->foto_bukti_url, 'nama' => 'Foto bukti']);
  $lampiranPenanganan = $a?->lampiran ?? collect();
  $sebelumList = $lampiranPenanganan->whereIn('tahap', ['sebelum', 'proses'])->map(fn ($item) => ['url' => $item->url_tampilan, 'nama' => $item->nama_file])->filter(fn ($item) => $item['url'])->values();
  $sesudahList = $lampiranPenanganan->where('tahap', 'sesudah')->map(fn ($item) => ['url' => $item->url_tampilan, 'nama' => $item->nama_file])->filter(fn ($item) => $item['url'])->values();
  if ($sebelumList->isEmpty() && $a?->foto_sebelum_url) $sebelumList->push(['url' => $a->foto_sebelum_url, 'nama' => 'Foto sebelum']);
  if ($sesudahList->isEmpty() && $a?->foto_sesudah_url) $sesudahList->push(['url' => $a->foto_sesudah_url, 'nama' => 'Foto sesudah']);
@endphp
<div class="master-page complaint-detail">
  <div class="ph"><div><h1>{{ $pengaduan->judul ?: 'Detail pengaduan' }}</h1><p>{{ $pengaduan->nomor_pengaduan ?: 'PGD-'.$pengaduan->idPelaporan }}</p></div><span class="badge {{ $status==='selesai'?'o':($status==='ditolak'?'b':'w') }}">{{ str_replace('_',' ',ucfirst($status)) }}</span></div>
  <div class="complaint-grid">
    <section class="card"><h3>Informasi pelapor</h3><dl class="detail-list"><div><dt>Nama siswa</dt><dd>{{ $pengaduan->siswa->nama ?? '-' }}</dd></div><div><dt>Kelas</dt><dd>{{ $pengaduan->siswa->kelas ?? '-' }}</dd></div><div><dt>NIS</dt><dd>{{ $pengaduan->nis }}</dd></div><div><dt>Email akun</dt><dd>{{ $pengaduan->siswa->user->email ?? '-' }}</dd></div></dl></section>
    <section class="card"><h3>Lokasi dan kategori</h3><dl class="detail-list"><div><dt>Lokasi</dt><dd>{{ $pengaduan->Lokasi }}</dd></div><div><dt>Kategori</dt><dd>{{ $pengaduan->kategori->ket_kategori ?? '-' }}</dd></div><div><dt>Diajukan</dt><dd>{{ $pengaduan->created_at?->format('d/m/Y H:i') }}</dd></div><div><dt>Petugas</dt><dd>{{ $a->petugas->nama ?? '-' }}</dd></div></dl></section>
    <section class="card complaint-description"><h3>Deskripsi</h3><p>{{ $pengaduan->Ket }}</p></section>
    <section class="card"><h3>Foto bukti</h3>@if($buktiList->isNotEmpty())<div class="attachment-gallery">@foreach($buktiList as $item)<figure><x-gambar :src="$item['url']" alt="Foto bukti pengaduan" class="complaint-photo"/><figcaption>{{ $item['nama'] }}</figcaption></figure>@endforeach</div>@else<x-gambar missing="Belum ada foto bukti"/>@endif</section>
  </div>
  <section class="card documentation-card">
    <h3>Dokumentasi penanganan</h3>
    <div class="documentation-grid">
      <section class="documentation-stage">
        <div class="documentation-stage-head"><h4>Foto sebelum</h4><span>{{ $sebelumList->count() }} foto</span></div>
        <div class="attachment-gallery">
          @if($sebelumList->isNotEmpty())
            @foreach($sebelumList as $item)
              <figure>
                <a class="documentation-image-link" href="{{ $item['url'] }}" target="_blank" rel="noopener">
                  <x-gambar :src="$item['url']" alt="Foto sebelum penanganan"/>
                </a>
                <figcaption>{{ $item['nama'] }}</figcaption>
              </figure>
            @endforeach
          @else
            <div class="documentation-empty">
              <svg class="i"><use href="#i-image"/></svg>
              <strong>Belum ada foto sebelum</strong>
            </div>
          @endif
        </div>
      </section>
      <section class="documentation-stage">
        <div class="documentation-stage-head"><h4>Foto sesudah</h4><span>{{ $sesudahList->count() }} foto</span></div>
        <div class="attachment-gallery">
          @if($sesudahList->isNotEmpty())
            @foreach($sesudahList as $item)
              <figure>
                <a class="documentation-image-link" href="{{ $item['url'] }}" target="_blank" rel="noopener">
                  <x-gambar :src="$item['url']" alt="Foto sesudah penanganan"/>
                </a>
                <figcaption>{{ $item['nama'] }}</figcaption>
              </figure>
            @endforeach
          @else
            <div class="documentation-empty">
              <svg class="i"><use href="#i-image"/></svg>
              <strong>Belum ada foto sesudah</strong>
            </div>
          @endif
        </div>
      </section>
    </div>
  </section>
  <section class="card"><h3>Riwayat status</h3><div class="complaint-timeline">@forelse($pengaduan->history->sortByDesc('created_at') as $item)<div><b>{{ $item->aktivitas }}</b><span>{{ $item->created_at?->format('d/m/Y H:i') }} · {{ $item->user->username ?? 'Sistem' }}</span><p>{{ $item->keterangan ?: '-' }}</p></div>@empty<div class="empty"><b>Belum ada riwayat</b></div>@endforelse</div></section>
  <div class="ac"><a class="btn out" href="{{ route('admin.pengaduan.daftar') }}">Kembali</a>@if($pengaduan->conversation)<a class="btn" href="{{ route('chat.show',$pengaduan->conversation) }}">Lihat percakapan</a>@endif</div>
</div>
@endsection
