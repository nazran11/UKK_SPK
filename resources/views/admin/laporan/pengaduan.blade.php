@extends('layouts.app')
@section('title', 'Laporan Pengaduan')
@section('role', 'admin')
@section('role_label', 'Admin')
@section('crumb', 'Laporan')
@section('initial', substr(Auth::user()->nama ?? Auth::user()->username, 0, 1))
@section('name', Auth::user()->nama ?? Auth::user()->username)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/utama.css') }}">
    <link rel="stylesheet" href="{{ asset('css/filter-laporan.css') }}">
    <style>
        .report-page .report-kpi { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; }
        .report-page .report-kpi .card { min-height:108px; box-sizing:border-box; }
        .report-page form.report-filter-clean { width:100%; box-sizing:border-box; }
        .report-table-card { min-width:0; overflow:hidden; }
        .report-table-card .table-responsive { max-width:100%; overflow-x:auto!important; overflow-y:hidden; border:1px solid #dde3ea; border-radius:8px; }
        .report-page-controls { display:flex!important; align-items:center!important; gap:5px!important; }
        .report-page-btn { width:34px!important; height:34px!important; border:1px solid #d9e0e8!important; border-radius:6px!important; display:inline-grid!important; place-items:center!important; background:#fff!important; color:#475569!important; }
        .report-page-btn.active { background:#1f3f73!important; border-color:#1f3f73!important; color:#fff!important; }
    </style>
@endpush

@section('content')
    <div class="master-page report-page">
        <div class="ph">
            <div>
                <h1>Laporan Pengaduan</h1>
                <p>Data pengaduan aktual dari seluruh aplikasi.</p>
            </div>
        </div>
        <div class="master-kpi report-kpi">
            <div class="card"><span>Total laporan</span><b>{{ $stats['total'] }}</b><em>Seluruh hasil filter</em></div>
            <div class="card"><span>Baru</span><b>{{ $stats['baru'] }}</b><em>Menunggu tindak lanjut</em></div>
            <div class="card"><span>Diproses</span><b>{{ $stats['proses'] }}</b><em>Dalam penanganan</em></div>
            <div class="card"><span>Selesai</span><b>{{ $stats['selesai'] }}</b><em>{{ $stats['persen'] }}% penyelesaian</em></div>
        </div>
        <form class="card report-filter report-filter-clean report-filter-index" method="GET" action="{{ route('admin.reports.index') }}" autocomplete="off">
            <div class="report-search"><label>Pencarian</label><input class="in" type="search" name="q" value="{{ request('q') }}" placeholder="Nomor, pelapor, judul, lokasi..."></div>
            <div class="fg"><label>Kategori</label><select class="in" name="kategori"><option value="">Semua kategori</option>@foreach ($categories as $category)<option value="{{ $category->idkategori }}" @selected(request('kategori') == $category->idkategori)>{{ $category->ket_kategori }}</option>@endforeach</select></div>
            <div class="fg"><label>Status</label><select class="in" name="status"><option value="">Semua status</option>@foreach (['baru', 'menunggu_verifikasi', 'menunggu_penugasan', 'ditugaskan', 'diproses', 'dikerjakan', 'selesai', 'ditolak'] as $status)<option value="{{ $status }}" @selected(request('status') == $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>@endforeach</select></div>
            <div class="fg report-location"><label>Lokasi</label><select class="in" name="lokasi"><option value="">Semua lokasi</option>@foreach ($locations as $location)<option value="{{ $location->id_lokasi }}" @selected(request('lokasi') == $location->id_lokasi)>{{ $location->nama_lokasi }}</option>@endforeach</select></div>
            <div class="report-dates">
                <div class="fg"><label>Dari</label><input class="in" type="date" name="dari" value="{{ request('dari') }}"></div>
                <div class="fg"><label>Sampai</label><input class="in" type="date" name="sampai" value="{{ request('sampai') }}"></div>
            </div>
            <div class="fg"><label>Jumlah data</label><select class="in" name="per_page" onchange="this.form.submit()">@foreach([10,25,50,100] as $perPage)<option value="{{ $perPage }}" @selected((int) request('per_page',10)===$perPage)>{{ $perPage }}</option>@endforeach</select></div>
            <div class="mf"><button class="btn" type="submit">Filter</button><a class="btn out" href="{{ route('admin.reports.index') }}">Reset</a></div>
        </form>
        <div class="card report-table-card">
            <p class="master-filter-summary">Menampilkan {{ $reports->firstItem() ?: 0 }} sampai {{ $reports->lastItem() ?: 0 }} dari {{ $reports->total() }} laporan</p>
            <div class="tw">
            <table id="admin-report-table" class="table table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Pengaduan</th>
                        <th>Pelapor</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Sarana/Judul</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Petugas</th>
                        <th>Progres</th>
                        <th>Status Penanganan</th>
                        <th>Tanggal Selesai</th>
                        <th class="c report-action-column no-export">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $index => $report)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $report->nomor_pengaduan ?: 'PGD-' . $report->idPelaporan }}</td>
                            <td>{{ $report->siswa->nama ?? '-' }}</td>
                            <td>{{ $report->kategori->ket_kategori ?? '-' }}</td>
                            <td>{{ $report->Lokasi ?: '-' }}</td>
                            <td>{{ $report->judul ?: '-' }}</td>
                            <td>{{ $report->created_at?->format('d/m/Y') ?: '-' }}</td>
                            <td>{{ str_replace('_', ' ', ucfirst($report->aspirasi->status ?? 'baru')) }}</td>
                            <td>{{ $report->aspirasi->petugas->nama ?? '-' }}</td>
                            <td>{{ $report->aspirasi ? ($report->aspirasi->progress ?? 0) . '%' : '-' }}</td>
                            <td>{{ str_replace('_', ' ', ucfirst($report->aspirasi->status ?? 'baru')) }}</td>
                            <td>{{ $report->aspirasi->completed_at?->format('d/m/Y H:i') ?: '-' }}</td>
                            <td class="c report-action-column no-export">
                                <a class="master-icon-btn master-view report-print-action" href="{{ route('admin.reports.surat', ['id' => $report->idPelaporan]) }}" target="_blank" rel="noopener" title="Cetak surat laporan" aria-label="Cetak surat laporan {{ $report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan }}">
                                    <svg class="i"><use href="#i-print" /></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="13"><div class="empty"><b>Tidak ada data laporan</b>Ubah atau reset filter untuk melihat data.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
            </div>
            @if($reports->hasPages())<div class="master-pagination">{{ $reports->links() }}</div>@endif
        </div>
    </div>
@endsection


