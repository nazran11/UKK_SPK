@extends('layouts.app')
@section('title', 'Pengaduan Diproses')@section('role', 'admin')@section('role_label', 'Admin')@section('crumb',
'Pengaduan / Diproses')@section('name', 'Admin Sekolah')@section('initial', 'A')
@push('scripts')<script src="{{ asset('js/utama.js') }}" defer></script>@endpush
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/utama.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pengaduan.css') }}">
@endpush
@section('content')
    <div class="master-page">
        <div class="ph">
            <div>
                <h1>Pengaduan diproses</h1>
                <p>Pantau progres penanganan petugas.</p>
            </div>
        </div>
        <div class="card master-data-card">
            <form class="master-filter-form complaint-filter complaint-filter-six" method="GET" action="{{ route('admin.pengaduan.diproses') }}" data-filter-form>
                <div class="search-field"><label class="form-label" for="processing-search">Pencarian pengaduan</label><input id="processing-search" class="in form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor, pelapor, judul, atau lokasi"></div>
                <div class="field"><label class="form-label" for="processing-category">Filter kategori</label><select id="processing-category" class="in form-select" name="kategori"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->idkategori }}" @selected(request('kategori')==$category->idkategori)>{{ $category->ket_kategori }}</option>@endforeach</select></div>
                <div class="field"><label class="form-label" for="processing-officer">Filter petugas</label><select id="processing-officer" class="in form-select" name="petugas"><option value="">Semua petugas</option>@foreach($petugas as $officer)<option value="{{ $officer->idpetugas }}" @selected(request('petugas')==$officer->idpetugas)>{{ $officer->nama }}</option>@endforeach</select></div>
                <div class="field"><label class="form-label" for="processing-date">Tanggal pengaduan</label><input id="processing-date" class="in form-control" type="date" name="tanggal" value="{{ request('tanggal') }}"></div>
                <div class="field"><label class="form-label" for="processing-sort">Urutkan berdasarkan</label><select id="processing-sort" class="in form-select" name="sort"><option value="latest" @selected(request('sort','latest')==='latest')>Terbaru</option><option value="oldest" @selected(request('sort')==='oldest')>Terlama</option></select></div>
                <div class="field master-filter-reset"><label class="form-label" aria-hidden="true">&nbsp;</label><button class="btn btn-outline-secondary out" type="button" data-master-reset="{{ route('admin.pengaduan.diproses') }}">Reset</button></div>
            </form>
            <p class="master-filter-summary">Menampilkan {{ $reports->count() }} dari {{ $reports->total() }} pengaduan diproses</p>
            <div class="tw">
                <table>
                    <thead>
                        <tr>
                            <th>Nomor</th>
                            <th>Siswa</th>
                            <th>Lokasi</th>
                            <th>Petugas</th>
                            <th>Mulai</th>
                            <th>Progres</th>
                            <th>Status</th>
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
                                <td>{{ $a->started_at?->format('d/m/Y') ?: '-' }}</td>
                                <td>
                                    <div class="progress-track"><i style="width:{{ $a->progress ?? 0 }}%"></i></div>
                                    <small>{{ $a->progress ?? 0 }}%</small>
                                </td>
                                <td><span class="badge w">{{ str_replace('_', ' ', ucfirst($a->status)) }}</span></td>
                                <td>
                                    <div class="master-actions"><a class="master-icon-btn master-view"
                                            href="{{ route('admin.pengaduan.show', $report) }}" title="Detail"><svg
                                                class="i">
                                                <use href="#i-eye" />
                                            </svg></a></div>
                                </td>
                        </tr>@empty<tr>
                                <td colspan="8">
                                    <div class="empty"><b>Tidak ada pengaduan diproses</b>Pengaduan yang ditugaskan akan
                                        muncul di sini.</div>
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
