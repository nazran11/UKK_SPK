@extends('layouts.app')
@section('title','Laporan Penanganan')
@section('role','petugas')
@section('role_label','Petugas')
@section('crumb','Laporan')
@section('initial', substr(Auth::user()->nama ?? Auth::user()->username, 0, 1))
@section('name', Auth::user()->nama ?? Auth::user()->username)
@push('styles')
<link rel="stylesheet" href="{{ asset('css/utama.css') }}">
<link rel="stylesheet" href="{{ asset('css/filter-laporan.css') }}">

<style>
.report-page .report-kpi{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
.report-table-card table{min-width:980px}
.report-table-card th,.report-table-card td{white-space:normal;overflow-wrap:anywhere}
@media(max-width:899px){.report-page .report-kpi{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.report-page .report-kpi{grid-template-columns:1fr}.report-table-card{padding:10px!important}}
</style>
@endpush
@section('content')
<div class="master-page report-page"><div class="ph"><div><h1>Laporan Penanganan</h1><p>Pengaduan yang ditugaskan kepada akun petugas ini.</p></div></div>
<div class="master-kpi report-kpi"><div class="card"><span>Total laporan</span><b>{{ $stats['total'] }}</b><em>Hasil filter aktif</em></div><div class="card"><span>Dalam progres</span><b>{{ $stats['proses'] }}</b><em>Menunggu penyelesaian</em></div><div class="card"><span>Selesai</span><b>{{ $stats['selesai'] }}</b><em>{{ $stats['persen'] }}% penyelesaian</em></div></div>
<form class="card report-filter report-filter-clean" method="GET" action="{{ route('petugas.reports.index') }}" autocomplete="off"><div class="report-search"><label>Pencarian</label><input class="in" type="search" name="q" value="{{ request('q') }}" placeholder="Nomor, pelapor, lokasi..."></div><div class="report-selects"><div class="fg"><label>Kategori</label><select class="in" name="kategori"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->idkategori }}" @selected(request('kategori')==$category->idkategori)>{{ $category->ket_kategori }}</option>@endforeach</select></div><div class="fg"><label>Status</label><select class="in" name="status"><option value="">Semua status</option>@foreach(['ditugaskan','diproses','dikerjakan','selesai','ditolak'] as $status)<option value="{{ $status }}" @selected(request('status')==$status)>{{ str_replace('_',' ',ucfirst($status)) }}</option>@endforeach</select></div></div><div class="report-dates"><div class="fg"><label>Dari</label><input class="in" type="date" name="dari" value="{{ request('dari') }}"></div><div class="fg"><label>Sampai</label><input class="in" type="date" name="sampai" value="{{ request('sampai') }}"></div></div><div class="fg"><label>Jumlah data</label><select class="in" name="per_page" onchange="this.form.submit()">@foreach([10,25,50,100] as $perPage)<option value="{{ $perPage }}" @selected((int) request('per_page',10)===$perPage)>{{ $perPage }}</option>@endforeach</select></div><div class="mf"><button class="btn" type="submit">Filter</button><a class="btn out" href="{{ route('petugas.reports.index') }}">Reset</a></div></form>
<div class="card report-table-card"><p class="master-filter-summary">Menampilkan {{ $reports->firstItem() ?: 0 }} sampai {{ $reports->lastItem() ?: 0 }} dari {{ $reports->total() }} laporan</p><div class="tw"><table id="petugas-report-table" class="table table-striped" style="width:100%"><thead><tr><th>No.</th><th>Nomor Pengaduan</th><th>Pelapor</th><th>Kategori</th><th>Lokasi</th><th>Tanggal Pengaduan</th><th>Status Penanganan</th><th>Progres</th><th>Tanggal Selesai</th></tr></thead><tbody>@foreach($reports as $index=>$report)<tr><td>{{ $index+1 }}</td><td>{{ $report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan }}</td><td>{{ $report->siswa->nama ?? '-' }}</td><td>{{ $report->kategori->ket_kategori ?? '-' }}</td><td>{{ $report->Lokasi ?: '-' }}</td><td>{{ $report->created_at?->format('d/m/Y') ?: '-' }}</td><td>{{ str_replace('_',' ',ucfirst($report->aspirasi->status ?? 'baru')) }}</td><td>{{ $report->aspirasi ? ($report->aspirasi->progress ?? 0).'%' : '-' }}</td><td>{{ $report->aspirasi->completed_at?->format('d/m/Y H:i') ?: '-' }}</td></tr>@endforeach</tbody></table></div>@if($reports->hasPages())<div class="master-pagination">{{ $reports->links() }}</div>@endif</div>
@endsection

