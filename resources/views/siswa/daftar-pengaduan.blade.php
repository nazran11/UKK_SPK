@extends('layouts.app')
@section('title','Pengaduan Saya')@section('role','siswa')@section('role_label','Siswa')@section('crumb','Pengaduan Saya')@section('name',Auth::user()->nama ?: Auth::user()->username)@section('initial',strtoupper(substr(Auth::user()->username,0,1)))
@push('styles')<link rel="stylesheet" href="{{ asset('css/utama.css') }}"><link rel="stylesheet" href="{{ asset('css/halaman-peran.css') }}">@endpush
@section('content')
<div class="master-page role-page">
  <div class="ph"><div><h1>Pengaduan saya</h1><p>Kelola dan pantau seluruh laporan yang Anda ajukan.</p></div><a class="btn" href="{{ route('siswa.buat-pengaduan') }}">Buat pengaduan</a></div>
  <div class="card master-data-card">
    <form class="master-filter-form role-filter" method="GET" action="{{ route('siswa.pengaduan.daftar') }}" data-filter-form>
      <div class="search-field"><input class="in" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor, judul, atau lokasi"></div>
      <select class="in" name="status"><option value="">Semua status</option>@foreach(['baru'=>'Baru','menunggu_penugasan'=>'Menunggu penugasan','ditugaskan'=>'Ditugaskan','dikerjakan'=>'Dikerjakan','selesai'=>'Selesai','ditolak'=>'Ditolak'] as $value=>$label)<option value="{{ $value }}" @selected(request('status')==$value)>{{ $label }}</option>@endforeach</select>
      <button class="btn out" type="button" data-master-reset="{{ route('siswa.pengaduan.daftar') }}">Reset</button>
    </form>
    <p class="master-filter-summary">Menampilkan {{ $reports->count() }} dari {{ $reports->total() }} pengaduan</p>
    <div class="report-grid">
      @forelse($reports as $report)
        @php $aspirasi=$report->aspirasi; $status=$aspirasi->status ?? 'baru'; @endphp
        <article class="report-card">
          <div class="report-card-head"><span class="badge {{ $status==='selesai'?'o':($status==='ditolak'?'b':'w') }}">{{ str_replace('_',' ',ucfirst($status)) }}</span><small>{{ $report->created_at?->format('d/m/Y') }}</small></div>
          <h2>{{ $report->judul ?: $report->Ket }}</h2>
          <p>{{ $report->Lokasi }} · {{ $report->kategori->ket_kategori ?? '-' }}</p>
          <div class="report-card-foot"><b>{{ $report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan }}</b><a class="btn out sm" href="{{ route('siswa.pengaduan.show',$report) }}">Detail</a></div>
        </article>
      @empty
        <div class="empty role-empty"><b>Belum ada pengaduan</b>Pengaduan yang Anda kirim akan muncul di sini.</div>
      @endforelse
    </div>
    @if($reports->hasPages())<div class="master-pagination">{{ $reports->links() }}</div>@endif
  </div>
</div>
@endsection
