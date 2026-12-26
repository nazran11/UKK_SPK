@extends('layouts.app')
@section('title','Semua Pengaduan')@section('role','admin')@section('role_label','Admin')@section('crumb','Pengaduan / Semua Pengaduan')@section('name','Admin Sekolah')@section('initial','A')
@push('styles')<link rel="stylesheet" href="{{ asset('css/utama.css') }}"><link rel="stylesheet" href="{{ asset('css/pengaduan.css') }}">@endpush
@section('content')
<div class="master-page">
  <div class="ph"><div><h1>Semua pengaduan</h1><p>Daftar seluruh laporan sarana sekolah.</p></div></div>
  <div class="card master-data-card">
    <form class="master-filter-form complaint-filter" method="GET" action="{{ route('admin.pengaduan.daftar') }}" data-filter-form>
      <div class="search-field"><input class="in" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor, siswa, judul, atau lokasi"></div>
      <select class="in" name="status"><option value="">Semua status</option>@foreach(['baru'=>'Baru','menunggu_verifikasi'=>'Menunggu verifikasi','menunggu_penugasan'=>'Menunggu penugasan','ditugaskan'=>'Ditugaskan','dikerjakan'=>'Dikerjakan','ditolak'=>'Ditolak','selesai'=>'Selesai'] as $value=>$label)<option value="{{ $value }}" @selected(request('status')==$value)>{{ $label }}</option>@endforeach</select>
      <select class="in" name="kategori"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->idkategori }}" @selected(request('kategori')==$category->idkategori)>{{ $category->ket_kategori }}</option>@endforeach</select>
      <input class="in" type="date" name="tanggal" value="{{ request('tanggal') }}" aria-label="Tanggal pengaduan">
      <button class="btn out" type="button" data-master-reset="{{ route('admin.pengaduan.daftar') }}">Reset</button>
    </form>
    <p class="master-filter-summary">Menampilkan {{ $reports->count() }} dari {{ $reports->total() }} pengaduan</p>
    <div class="tw"><table><thead><tr><th>Nomor</th><th>Siswa</th><th>Lokasi</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th>Petugas</th><th style="width:116px"></th></tr></thead><tbody>
    @forelse($reports as $report)
      @php $aspirasi=$report->aspirasi; $status=$aspirasi->status ?? 'baru'; @endphp
      <tr><td><b>{{ $report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan }}</b></td><td>{{ $report->siswa->nama ?? '-' }}<small class="table-muted">{{ $report->siswa->kelas ?? '' }}</small></td><td>{{ $report->Lokasi }}</td><td>{{ $report->kategori->ket_kategori ?? '-' }}</td><td>{{ $report->created_at?->format('d/m/Y') }}</td><td><span class="badge {{ $status==='selesai'?'o':($status==='ditolak'?'b':'w') }}">{{ str_replace('_',' ',ucfirst($status)) }}</span></td><td>{{ $aspirasi->petugas->nama ?? '-' }}</td><td><div class="master-actions"><a class="master-icon-btn master-view" href="{{ route('admin.pengaduan.show',$report) }}" title="Detail"><svg class="i"><use href="#i-eye"/></svg></a>@if($report->conversation)<a class="master-icon-btn master-edit" href="{{ route('chat.show',$report->conversation) }}" title="Percakapan"><svg class="i"><use href="#i-chat"/></svg></a>@endif</div></td></tr>
    @empty<tr><td colspan="8"><div class="empty"><b>Belum ada pengaduan</b>Pengaduan siswa akan muncul di sini.</div></td></tr>@endforelse
    </tbody></table></div>
    @if($reports->hasPages())<div class="master-pagination">{{ $reports->links() }}</div>@endif
  </div>
</div>
@endsection
