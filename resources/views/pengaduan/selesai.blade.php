@extends('layouts.app')
@section('title', 'Pengaduan Selesai')@section('role', 'admin')@section('role_label', 'Admin')@section('crumb',
'Pengaduan / Selesai')@section('name', 'Admin Sekolah')@section('initial', 'A')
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
