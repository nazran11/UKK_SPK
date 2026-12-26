@extends('layouts.app')
@section('title','Penyelesaian')
@section('role', Auth::user()->role)
@section('role_label', Auth::user()->role === 'petugas' ? 'Petugas' : 'Admin')
@section('crumb','Transaksi / Penyelesaian')
@section('name', Auth::user()->nama ?: Auth::user()->username)
@section('initial', strtoupper(substr(Auth::user()->username, 0, 1)))

@push('scripts')<script src="{{ asset('js/utama.js') }}" defer></script>@endpush
@push('styles')
<link rel="stylesheet" href="{{ asset('css/utama.css') }}">
<link rel="stylesheet" href="{{ asset('css/pengaduan.css') }}">
@endpush

@section('content')
<div class="master-page">
  <div class="ph"><div><h1>Penyelesaian pengaduan</h1><p>Selesaikan laporan dengan dokumentasi dan catatan hasil.</p></div></div>
  <div class="card master-data-card">
    <form class="master-filter-form complaint-filter complaint-filter-six" method="GET" action="{{ Auth::user()->role === 'petugas' ? route('petugas.penyelesaian.index') : route('admin.transaksi.resolution') }}" data-filter-form>
      <div class="search-field"><label class="form-label" for="resolution-search">Pencarian pengaduan</label><input id="resolution-search" class="in form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor, pelapor, judul, atau lokasi"></div>
      <div class="field"><label class="form-label" for="resolution-category">Filter kategori</label><select id="resolution-category" class="in form-select" name="kategori"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->idkategori }}" @selected(request('kategori')==$category->idkategori)>{{ $category->ket_kategori }}</option>@endforeach</select></div>
      <div class="field"><label class="form-label" for="resolution-status">Filter status</label><select id="resolution-status" class="in form-select" name="status"><option value="">Semua status</option><option value="dikerjakan" @selected(request('status')==='dikerjakan')>Dikerjakan</option><option value="diproses" @selected(request('status')==='diproses')>Diproses</option><option value="selesai" @selected(request('status')==='selesai')>Selesai</option></select></div>
      <div class="field"><label class="form-label" for="resolution-date">Tanggal pengaduan</label><input id="resolution-date" class="in form-control" type="date" name="tanggal" value="{{ request('tanggal') }}"></div>
      <div class="field"><label class="form-label" for="resolution-sort">Urutkan berdasarkan</label><select id="resolution-sort" class="in form-select" name="sort"><option value="latest" @selected(request('sort','latest')==='latest')>Terbaru</option><option value="oldest" @selected(request('sort')==='oldest')>Terlama</option></select></div>
      <div class="field master-filter-reset"><label class="form-label" aria-hidden="true">&nbsp;</label><button class="btn btn-outline-secondary out" type="button" data-master-reset="{{ Auth::user()->role === 'petugas' ? route('petugas.penyelesaian.index') : route('admin.transaksi.resolution') }}">Reset</button></div>
    </form>
    <p class="master-filter-summary">Menampilkan {{ $reports->count() }} dari {{ $reports->total() }} penyelesaian</p>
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
