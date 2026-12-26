@extends('layouts.app')
@section('title','Detail Penanganan')@section('role','petugas')@section('role_label','Petugas')@section('crumb','Penanganan / Detail')@section('name',Auth::user()->nama ?: Auth::user()->username)@section('initial',strtoupper(substr(Auth::user()->username,0,1)))
@push('styles')<link rel="stylesheet" href="{{ asset('css/utama.css') }}"><link rel="stylesheet" href="{{ asset('css/halaman-peran.css') }}">@endpush
@section('content')
@php
  $aspirasi = $pengaduan->aspirasi;
  $status = $aspirasi->status ?? 'baru';
  $lampiranPenanganan = $aspirasi?->lampiran ?? collect();
  $sebelumList = $lampiranPenanganan->whereIn('tahap', ['sebelum', 'proses'])->map(fn ($item) => ['url' => $item->url_tampilan, 'nama' => $item->nama_file])->filter(fn ($item) => $item['url'])->values();
  $sesudahList = $lampiranPenanganan->where('tahap', 'sesudah')->map(fn ($item) => ['url' => $item->url_tampilan, 'nama' => $item->nama_file])->filter(fn ($item) => $item['url'])->values();
  if ($sebelumList->isEmpty() && $aspirasi?->foto_sebelum_url) $sebelumList->push(['url' => $aspirasi->foto_sebelum_url, 'nama' => 'Foto sebelum']);
  if ($sesudahList->isEmpty() && $aspirasi?->foto_sesudah_url) $sesudahList->push(['url' => $aspirasi->foto_sesudah_url, 'nama' => 'Foto sesudah']);
@endphp
<div class="master-page role-page role-detail">
  <div class="ph"><div><h1>{{ $pengaduan->judul ?: 'Detail penanganan' }}</h1><p>{{ $pengaduan->nomor_pengaduan ?: 'PGD-'.$pengaduan->idPelaporan }}</p></div><span class="badge {{ $status==='selesai'?'o':'w' }}">{{ str_replace('_',' ',ucfirst($status)) }}</span></div>
  <div class="role-detail-grid">
    <section class="card role-info-card"><h2>Informasi pelapor</h2><dl><div><dt>Nama siswa</dt><dd>{{ $pengaduan->siswa->nama ?? '-' }}</dd></div><div><dt>Kelas</dt><dd>{{ $pengaduan->siswa->kelas ?? '-' }}</dd></div><div><dt>Lokasi</dt><dd>{{ $pengaduan->Lokasi }}</dd></div><div><dt>Kategori</dt><dd>{{ $pengaduan->kategori->ket_kategori ?? '-' }}</dd></div></dl></section>
    <section class="card role-info-card"><h2>Perkembangan</h2><div class="role-progress"><span>Progres {{ $aspirasi->progress ?? 0 }}%</span><div><i style="width:{{ $aspirasi->progress ?? 0 }}%"></i></div></div><p class="role-description">{{ $aspirasi->progress_note ?: 'Belum ada catatan perkembangan.' }}</p></section>
  </div>
  <section class="card role-timeline-card documentation-card">
    <h2>Dokumentasi penanganan</h2>
    <div class="documentation-grid">
      <section class="documentation-stage">
        <div class="documentation-stage-head"><h4>Foto sebelum</h4><span>{{ $sebelumList->count() }} foto</span></div>
        <div class="attachment-gallery">
          @if($sebelumList->isNotEmpty())
            @foreach($sebelumList as $item)
              <figure><a class="documentation-image-link" href="{{ $item['url'] }}" target="_blank" rel="noopener"><x-gambar :src="$item['url']" alt="Foto sebelum penanganan"/></a><figcaption>{{ $item['nama'] }}</figcaption></figure>
            @endforeach
          @else
            <div class="documentation-empty"><svg class="i"><use href="#i-image"/></svg><strong>Belum ada foto sebelum</strong></div>
          @endif
        </div>
      </section>
      <section class="documentation-stage">
        <div class="documentation-stage-head"><h4>Foto sesudah</h4><span>{{ $sesudahList->count() }} foto</span></div>
        <div class="attachment-gallery">
          @if($sesudahList->isNotEmpty())
            @foreach($sesudahList as $item)
              <figure><a class="documentation-image-link" href="{{ $item['url'] }}" target="_blank" rel="noopener"><x-gambar :src="$item['url']" alt="Foto sesudah penanganan"/></a><figcaption>{{ $item['nama'] }}</figcaption></figure>
            @endforeach
          @else
            <div class="documentation-empty"><svg class="i"><use href="#i-image"/></svg><strong>Belum ada foto sesudah</strong></div>
          @endif
        </div>
      </section>
    </div>
  </section>
  <section class="card role-timeline-card"><h2>Riwayat penanganan</h2><div class="role-timeline">@forelse($pengaduan->history->sortBy('created_at') as $item)<article><span class="role-timeline-dot"></span><div><b>{{ $item->aktivitas }}</b><small>{{ $item->created_at?->format('d/m/Y H:i') }}</small><p>{{ $item->keterangan ?: '-' }}</p></div></article>@empty<div class="empty"><b>Belum ada riwayat</b></div>@endforelse</div></section>
  <div class="role-actions"><a class="btn out" href="{{ route('petugas.pengaduan.daftar') }}">Kembali</a>@if($pengaduan->conversation)<a class="btn" href="{{ route('chat.show',$pengaduan->conversation) }}">Buka percakapan</a>@endif</div>
</div>
@endsection
