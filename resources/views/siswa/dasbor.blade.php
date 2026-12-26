@extends('layouts.app')
@push('styles')<link rel="stylesheet" href="{{ asset('css/halaman-peran.css') }}">@endpush
@section('title','Dashboard Siswa')@section('role','siswa')@section('role_label','Siswa')@section('crumb','Dashboard')@section('name', $siswa->nama ?? 'Siswa')@section('initial', strtoupper(substr($siswa->nama ?? 'S', 0, 1)))
@section('content')
<div class="ph"><div><h1>Halo, {{ $siswa->nama ?? 'Siswa' }}</h1><p>Pantau laporan yang Anda buat.</p></div><a class="btn" href="{{ route('siswa.buat-pengaduan') }}">Buat pengaduan</a></div>
<div class="board">
  <div class="kpi">
    <div class="card k"><span>Total pengaduan</span><b data-count="{{ $counts['total'] }}">0</b><em>Riwayat akun Anda</em></div>
    <div class="card k"><span>Menunggu</span><b data-count="{{ $counts['menunggu'] }}">0</b><em style="color:var(--bad)">Belum diproses</em></div>
    <div class="card k"><span>Diproses</span><b data-count="{{ $counts['diproses'] }}">0</b><em style="color:var(--warn)">Sedang ditangani</em></div>
    <div class="card k"><span>Selesai</span><b data-count="{{ $counts['selesai'] }}">0</b><em style="color:var(--ok)">Sudah selesai</em></div>
  </div>
  <div class="card b12">
    <div class="ch"><h3>Riwayat pengaduan terbaru</h3></div>
    @if ($latestReports->isEmpty())
      <div class="empty"><b>Belum ada pengaduan</b>Buat pengaduan pertama Anda dari menu Buat Pengaduan.</div>
    @else
      <div class="tw"><table><thead><tr><th>Pengaduan</th><th>Kategori</th><th>Lokasi</th><th>Status</th><th>Tanggal</th></tr></thead><tbody>
        @foreach ($latestReports as $report)
          @php $status = $report->aspirasi->status ?? 'baru'; @endphp
          <tr><td><b>{{ $report->Ket }}</b></td><td>{{ $report->kategori->ket_kategori ?? '-' }}</td><td>{{ $report->Lokasi }}</td><td><span class="badge {{ $status === 'selesai' ? 'o' : ($status === 'baru' ? 'b' : 'w') }}">{{ ucfirst($status) }}</span></td><td>{{ $report->created_at?->format('d/m/Y') }}</td></tr>
        @endforeach
      </tbody></table></div>
    @endif
  </div>
</div>
@endsection
