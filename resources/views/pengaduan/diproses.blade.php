@extends('layouts.app')
@section('title', 'Pengaduan Diproses')@section('role', 'admin')@section('role_label', 'Admin')@section('crumb',
'Pengaduan / Diproses')@section('name', 'Admin Sekolah')@section('initial', 'A')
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
