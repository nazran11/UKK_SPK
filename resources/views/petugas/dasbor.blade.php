@extends('layouts.app')
@push('styles')<link rel="stylesheet" href="{{ asset('css/halaman-peran.css') }}">@endpush
@section('title','Dashboard Petugas')@section('role','petugas')@section('role_label','Petugas')@section('crumb','Dashboard')@section('name', $petugas->nama ?? 'Petugas')@section('initial', strtoupper(substr($petugas->nama ?? 'P', 0, 1)))
@section('content')
  <div class="ph"><div><h1><span data-greet>Selamat datang</span>, {{ $petugas->nama ?? 'Petugas' }}</h1><p>Pantau tugas penanganan yang ditugaskan kepada akun Anda.</p></div></div>
  <div class="board">
    <div class="kpi">
      <div class="card k"><span>Total ditangani</span><b data-count="{{ $counts['total'] }}">0</b><em>Pengaduan terkait akun</em></div>
      <div class="card k"><span>Menunggu</span><b data-count="{{ $counts['baru'] }}">0</b><em style="color:var(--bad)">Perlu ditinjau</em></div>
      <div class="card k"><span>Diproses</span><b data-count="{{ $counts['diproses'] }}">0</b><em style="color:var(--warn)">Sedang dikerjakan</em></div>
      <div class="card k"><span>Selesai</span><b data-count="{{ $counts['selesai'] }}">0</b><em style="color:var(--ok)">Tugas terselesaikan</em></div>
    </div>
    <div class="card b12">
      <div class="ch"><h3>Daftar pengaduan ditangani</h3></div>
      @if ($latestReports->isEmpty())
        <div class="empty"><b>Belum ada tugas</b>Tidak ada pengaduan yang ditugaskan kepada akun ini.</div>
      @else
        <div class="tw"><table><thead><tr><th>Pengaduan</th><th>Siswa</th><th>Lokasi</th><th>Status</th></tr></thead><tbody>
          @foreach ($latestReports as $report)
            @php $input = $report->inputAspirasi; @endphp
            <tr><td><a href="{{ route('petugas.pengaduan.show',$input) }}"><b>{{ $input->Ket ?? '-' }}</b></a></td><td>{{ $input->siswa->nama ?? '-' }}</td><td>{{ $input->Lokasi ?? '-' }}</td><td><span class="badge {{ $report->status === 'selesai' ? 'o' : ($report->status === 'baru' ? 'b' : 'w') }}">{{ ucfirst($report->status) }}</span></td></tr>
          @endforeach
        </tbody></table></div>
      @endif
    </div>
  </div>
@endsection
