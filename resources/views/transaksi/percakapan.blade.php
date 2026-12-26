@extends('layouts.app')
@section('title','Percakapan Pengaduan')@section('role',Auth::user()->role)@section('role_label',ucfirst(Auth::user()->role))@section('crumb','Percakapan Pengaduan')@section('name',Auth::user()->nama ?: Auth::user()->username)@section('initial',strtoupper(substr(Auth::user()->username,0,1)))
@push('styles')<link rel="stylesheet" href="{{ asset('css/utama.css') }}"><link rel="stylesheet" href="{{ asset('css/percakapan.css') }}"><link rel="stylesheet" href="{{ asset('css/percakapan-responsif.css') }}">@endpush
@section('content')
<div class="chat-page {{ $selected ? 'has-selection' : 'no-selection' }}">
  <aside class="chat-sidebar">
    <div class="chat-sidebar-head"><div><h1>Percakapan</h1><p>{{ $conversations->count() }} pengaduan</p></div><button class="chat-list-close" type="button" data-chat-list-toggle aria-expanded="false">Tutup</button></div>
    <label class="chat-search"><svg class="i" aria-hidden="true"><use href="#i-search" /></svg><input class="in" type="search" id="chat-search" aria-label="Cari percakapan atau nama pengguna" placeholder="Cari percakapan atau nama pengguna..."></label>
    <div class="chat-list">
      @forelse($conversations as $conversation)
        @php
          $last = $conversation->messages->sortBy('id_message')->last();
          $report = $conversation->report;
          $peerName = Auth::user()->role === 'siswa'
            ? ($report->aspirasi->petugas->user->nama ?? $report->aspirasi->petugas->nama ?? 'Petugas')
            : ($report->siswa->nama ?? 'Siswa');
          $peerUser = Auth::user()->role === 'siswa' ? $report->aspirasi->petugas->user : $report->siswa->user;
          $unread = Auth::user()->role === 'admin' ? 0 : $conversation->messages->where('id_user', '!=', Auth::id())->whereNull('dibaca_at')->count();
        @endphp
        <a class="chat-item {{ $selected && $selected->id_conversation==$conversation->id_conversation?'active':'' }}" href="{{ route('chat.show',$conversation) }}" data-chat-search="{{ strtolower(($report->nomor_pengaduan ?: '').' '.$peerName.' '.($report->siswa->nama ?? '').' '.($report->Lokasi ?: '')) }}">
          <span class="chat-avatar">@if($peerUser?->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($peerUser->avatar))<img src="{{ route('lampiran.show', ['path' => $peerUser->avatar]) }}" alt="" data-image-fallback><span class="avatar-fallback" hidden>{{ strtoupper(substr($peerName,0,1)) }}</span>@else{{ strtoupper(substr($peerName,0,1)) }}@endif</span>
          <span class="chat-item-copy"><b>{{ $peerName }}</b><small class="chat-item-number">{{ $report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan }}</small><small>{{ $last->pesan ?? 'Belum ada pesan' }}</small></span>
          <span class="chat-item-meta"><small>{{ $last?->created_at?->format('H:i') }}</small>@if($unread)<b class="chat-unread">{{ $unread }}</b>@endif</span>
        </a>
      @empty
        <div class="chat-empty"><svg class="i" aria-hidden="true"><use href="#i-chat" /></svg><b>Belum ada percakapan</b><span>Percakapan pengaduan yang tersedia akan muncul di sini.</span></div>
      @endforelse
    </div>
  </aside>

  <section class="chat-main">
    @if($selected)
      @php $report=$selected->report; $aspirasi=$report->aspirasi; @endphp
      <header class="chat-header">
        @php
          $peerName = Auth::user()->role === 'siswa'
            ? ($aspirasi->petugas->user->nama ?? $aspirasi->petugas->nama ?? 'Petugas')
            : ($report->siswa->nama ?? 'Siswa');
          $peerUser = Auth::user()->role === 'siswa' ? $aspirasi->petugas->user : $report->siswa->user;
          $peerRole = Auth::user()->role === 'admin'
            ? 'Pemantauan admin · siswa dan petugas'
            : (Auth::user()->role === 'siswa' ? 'Petugas' : 'Siswa');
        @endphp
        <button class="chat-list-toggle" type="button" data-chat-list-toggle aria-expanded="false">Daftar</button>
        <span class="chat-avatar">@if($peerUser?->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($peerUser->avatar))<img src="{{ route('lampiran.show', ['path' => $peerUser->avatar]) }}" alt="" data-image-fallback><span class="avatar-fallback" hidden>{{ strtoupper(substr($peerName,0,1)) }}</span>@else{{ strtoupper(substr($peerName,0,1)) }}@endif</span>
        <div class="chat-peer-copy"><b>{{ $peerName }}</b><small>{{ $peerRole }} · {{ $report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan }} · {{ str_replace('_',' ',ucfirst($aspirasi->status ?? 'baru')) }}</small></div>
        <a class="chat-details" href="{{ Auth::user()->role === 'admin' ? route('admin.pengaduan.show', $report) : (Auth::user()->role === 'siswa' ? route('siswa.pengaduan.show', $report) : route('petugas.pengaduan.show', $report)) }}" aria-label="Lihat detail pengaduan" title="Detail pengaduan"><svg class="i" aria-hidden="true"><use href="#i-file" /></svg><span>Detail</span></a>
      </header>
      <div class="chat-messages" id="chat-messages" data-conversation="{{ $selected->id_conversation }}" data-user="{{ Auth::id() }}" aria-live="polite" aria-relevant="additions text"></div>
      @if(Auth::user()->role !== 'admin')
        <form class="chat-input" id="chat-form">
          @csrf
          <textarea id="chat-text" rows="1" maxlength="2000" placeholder="Ketik pesan..."></textarea>
          <button type="submit" class="chat-send" aria-label="Kirim pesan"><svg class="i"><use href="#i-arrow"/></svg></button>
        </form>
      @else
        <div class="chat-readonly">Mode pemantauan · Admin tidak dapat mengirim pesan</div>
      @endif
    @else
      <div class="chat-placeholder"><span class="chat-empty-icon"><svg class="i" aria-hidden="true"><use href="#i-chat" /></svg></span><b>Mulai Percakapan</b><span>Pilih percakapan dari daftar untuk membaca atau mengirim pesan.</span></div>
    @endif
  </section>
</div>
<script src="{{ asset('js/percakapan.js') }}" defer></script>
@endsection
