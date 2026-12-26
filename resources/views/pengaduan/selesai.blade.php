@extends('layouts.app')
@section('title', 'Pengaduan Selesai')@section('role', 'admin')@section('role_label', 'Admin')@section('crumb',
'Pengaduan / Selesai')@section('name', 'Admin Sekolah')@section('initial', 'A')
@push('scripts')<script src="{{ asset('js/utama.js') }}" defer></script>@endpush
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/utama.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pengaduan.css') }}">
@endpush
@section('content')
    <div class="master-page">
        <div class="ph">
            <div>
                <h1>Pengaduan selesai</h1>
                <p>Arsip laporan yang telah ditangani.</p>
            </div>
        </div>
        <div class="card master-data-card">
            <form class="master-filter-form complaint-filter complaint-filter-five" method="GET" action="{{ route('admin.pengaduan.selesai') }}" data-filter-form>
                <div class="search-field"><label class="form-label" for="completed-search">Pencarian pengaduan</label><input id="completed-search" class="in form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor, pelapor, judul, atau lokasi"></div>
                <div class="field"><label class="form-label" for="completed-category">Filter kategori</label><select id="completed-category" class="in form-select" name="kategori"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->idkategori }}" @selected(request('kategori')==$category->idkategori)>{{ $category->ket_kategori }}</option>@endforeach</select></div>
                <div class="field"><label class="form-label" for="completed-date">Tanggal pengaduan</label><input id="completed-date" class="in form-control" type="date" name="tanggal" value="{{ request('tanggal') }}"></div>
                <div class="field"><label class="form-label" for="completed-sort">Urutkan berdasarkan</label><select id="completed-sort" class="in form-select" name="sort"><option value="latest" @selected(request('sort','latest')==='latest')>Terbaru</option><option value="oldest" @selected(request('sort')==='oldest')>Terlama</option></select></div>
                <div class="field master-filter-reset"><label class="form-label" aria-hidden="true">&nbsp;</label><button class="btn btn-outline-secondary out" type="button" data-master-reset="{{ route('admin.pengaduan.selesai') }}">Reset</button></div>
            </form>
            <p class="master-filter-summary">Menampilkan {{ $reports->count() }} dari {{ $reports->total() }} pengaduan selesai</p>
            <div class="tw">
                <table>
                    <thead>
                        <tr>
                            <th>Nomor</th>
                            <th>Pelapor</th>
                            <th>Lokasi</th>
                            <th>Petugas</th>
                            <th>Diajukan</th>
                            <th>Selesai</th>
                            <th>Hasil</th>
                            <th style="width:70px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $report)
                            @php $a=$report->aspirasi; @endphp
                            <tr>
                                <td><b>{{ $report->nomor_pengaduan ?: 'PGD-' . $report->idPelaporan }}</b></td>
                                <td>{{ $report->siswa->nama ?? '-' }}</td>
                                <td>{{ $report->Lokasi }}</td>
                                <td>{{ $a->petugas->nama ?? '-' }}</td>
                                <td>{{ $report->created_at?->format('d/m/Y') }}</td>
                                <td>{{ $a->completed_at?->format('d/m/Y') ?: '-' }}</td>
                                <td>{{ $a->resolution_note ?: '-' }}</td>
                                <td><a class="master-icon-btn master-view" href="{{ route('admin.pengaduan.show', $report) }}"
                                        title="Detail"><svg class="i">
                                            <use href="#i-eye" />
                                        </svg></a></td>
                        </tr>@empty<tr>
                                <td colspan="8">
                                    <div class="empty"><b>Belum ada pengaduan selesai</b>Pengaduan yang sudah diselesaikan
                                        akan menjadi arsip di sini.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($reports->hasPages())
                <div class="master-pagination">{{ $reports->links() }}</div>
            @endif
        </div>
    </div>
@endsection
