@extends('layouts.app')
@section('title','Penyelesaian')
@section('role', Auth::user()->role)
@section('role_label', Auth::user()->role === 'petugas' ? 'Petugas' : 'Admin')
@section('crumb','Transaksi / Penyelesaian')
@section('name', Auth::user()->nama ?: Auth::user()->username)
@section('initial', strtoupper(substr(Auth::user()->username, 0, 1)))

@push('styles')
<link rel="stylesheet" href="{{ asset('css/utama.css') }}">
<link rel="stylesheet" href="{{ asset('css/pengaduan.css') }}">
@endpush

@section('content')
<div class="master-page">
  <div class="ph"><div><h1>Penyelesaian pengaduan</h1><p>Selesaikan laporan dengan dokumentasi dan catatan hasil.</p></div></div>
  <div class="card master-data-card">
    <div class="tw">
      <table>
        <thead><tr><th>Nomor</th><th>Lokasi</th><th>Petugas</th><th>Progres</th><th>Status</th><th style="width:130px"></th></tr></thead>
        <tbody>
        @forelse($reports as $report)
          @php
            $aspirasi = $report->aspirasi;
            $canComplete = Auth::user()->role === 'admin' || (int) $aspirasi->idpetugas === (int) (Auth::user()->petugas->idpetugas ?? 0);
          @endphp
          <tr>
            <td><b>{{ $report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan }}</b></td>
            <td>{{ $report->Lokasi }}</td>
            <td>{{ $aspirasi->petugas->nama ?? '-' }}</td>
            <td><div class="progress-track"><i style="width:{{ $aspirasi->progress ?? 0 }}%"></i></div><small>{{ $aspirasi->progress ?? 0 }}%</small></td>
            <td><span class="badge {{ $aspirasi->status === 'selesai' ? 'o' : 'w' }}">{{ str_replace('_',' ',ucfirst($aspirasi->status)) }}</span></td>
            <td>
              @if($aspirasi->status !== 'selesai' && $canComplete)
                <button class="master-icon-btn master-edit" type="button" data-open="c-{{ $report->idPelaporan }}" title="Selesaikan"><svg class="i"><use href="#i-check"/></svg></button>
              @else
                <a class="master-icon-btn master-view" href="{{ Auth::user()->role === 'admin' ? route('admin.pengaduan.show', $report) : route('petugas.pengaduan.show', $report) }}" title="Detail"><svg class="i"><use href="#i-eye"/></svg></a>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="6"><div class="empty"><b>Tidak ada data penyelesaian</b>Pengaduan siap selesai akan muncul di sini.</div></td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    @if($reports->hasPages())<div class="master-pagination">{{ $reports->links() }}</div>@endif
  </div>
</div>
@endsection

@push('modals')
@foreach($reports as $report)
  @php
    $aspirasi = $report->aspirasi;
    $canComplete = Auth::user()->role === 'admin' || (int) $aspirasi->idpetugas === (int) (Auth::user()->petugas->idpetugas ?? 0);
  @endphp
  @if($aspirasi->status !== 'selesai' && $canComplete)
  <div class="ov" id="c-{{ $report->idPelaporan }}">
    <div class="md">
      <h3>Selesaikan pengaduan?</h3>
      <p>Pastikan perbaikan selesai dan dokumentasi sudah tersedia.</p>
      <form method="POST" enctype="multipart/form-data" action="{{ Auth::user()->role === 'petugas' ? route('petugas.penyelesaian.complete', $report) : route('admin.transaksi.complete', $report) }}">
        @csrf
        <div class="field"><label>Catatan penyelesaian</label><textarea class="in" name="resolution_note" rows="3" required></textarea></div>
        <div class="field"><label>Foto sesudah</label><input class="in" type="file" name="foto_sesudah[]" accept=".jpg,.jpeg,.png,.webp" data-image-preview multiple required><small>Pilih hingga 5 foto JPG, PNG, atau WEBP; maksimal 4 MB per foto.</small><div class="image-upload-preview" data-image-preview-container hidden></div></div>
        <div class="ac"><button type="button" class="btn out" data-close>Batal</button><button class="btn" type="submit">Konfirmasi selesai</button></div>
      </form>
    </div>
  </div>
  @endif
@endforeach
@endpush
@push('scripts')<script src="{{ asset('js/pratinjau-gambar.js') }}" defer></script>@endpush
