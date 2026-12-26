@extends('layouts.app')
@section('title', 'Verifikasi Pengaduan')
@section('role', 'admin')
@section('role_label', 'Admin')
@section('crumb', 'Transaksi / Verifikasi')
@section('name', 'Admin Sekolah')
@section('initial', 'A')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/utama.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pengaduan.css') }}">
@endpush
@section('content')<div class="master-page">
        <div class="ph">
            <div>
                <h1>Verifikasi pengaduan</h1>
                <p>Tinjau bukti, lokasi, dan kategori sebelum penugasan.</p>
            </div>
        </div>
        <div class="card master-data-card">
            <div class="tw">
                <table>
                    <thead>
                        <tr>
                            <th>Nomor</th>
                            <th>Pelapor</th>
                            <th>Judul</th>
                            <th>Lokasi</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th style="width:116px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $report)
                            <tr>
                                <td><b>{{ $report->nomor_pengaduan ?: 'PGD-' . $report->idPelaporan }}</b></td>
                                <td>{{ $report->siswa->nama ?? '-' }}</td>
                                <td>{{ $report->judul ?: $report->Ket }}</td>
                                <td>{{ $report->Lokasi }}</td>
                                <td>{{ $report->kategori->ket_kategori ?? '-' }}</td>
                                <td>{{ $report->created_at?->format('d/m/Y') }}</td>
                                <td>
                                    <div class="master-actions"><a class="master-icon-btn master-view"
                                            href="{{ route('admin.pengaduan.show', $report) }}" title="Detail"><svg
                                                class="i">
                                                <use href="#i-eye" />
                                            </svg></a><button class="master-icon-btn master-edit" type="button"
                                            data-open="v-{{ $report->idPelaporan }}" title="Terima"><svg class="i">
                                                <use href="#i-check" />
                                            </svg></button><button class="master-icon-btn master-delete" type="button"
                                            data-open="r-{{ $report->idPelaporan }}" title="Tolak"><svg class="i">
                                                <use href="#i-trash" />
                                            </svg></button></div>
                                </td>
                        </tr>@empty<tr>
                                <td colspan="7">
                                    <div class="empty"><b>Tidak ada data verifikasi</b>Semua pengaduan sudah diperiksa.
                                    </div>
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

@push('modals')
@foreach ($reports as $report)
    <div class="ov" id="v-{{ $report->idPelaporan }}">
        <div class="md">
            <h3>Terima pengaduan?</h3>
            <p>{{ $report->nomor_pengaduan ?: 'PGD-' . $report->idPelaporan }}</p>
            <form method="POST" action="{{ route('admin.transaksi.accept', $report) }}">@csrf<div class="field">
                    <label>Catatan</label>
                    <textarea class="in" name="keterangan" rows="3"></textarea>
                </div>
                <div class="ac"><button type="button" class="btn out" data-close>Batal</button><button
                        class="btn" type="submit">Terima</button></div>
            </form>
        </div>
    </div>
    <div class="ov" id="r-{{ $report->idPelaporan }}">
        <div class="md">
            <h3>Tolak pengaduan?</h3>
            <form method="POST" action="{{ route('admin.transaksi.reject', $report) }}">@csrf<div class="field">
                    <label>Alasan wajib</label>
                    <textarea class="in" name="alasan" rows="3" required></textarea>
                </div>
                <div class="ac"><button type="button" class="btn out" data-close>Batal</button><button
                        class="btn danger" type="submit">Tolak</button></div>
            </form>
        </div>
    </div>
@endforeach
@endpush
