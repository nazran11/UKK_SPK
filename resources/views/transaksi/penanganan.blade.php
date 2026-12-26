@extends('layouts.app')
@section('title','Penanganan')
@section('role', Auth::user()->role)
@section('role_label', Auth::user()->role === 'petugas' ? 'Petugas' : 'Admin')
@section('crumb','Transaksi / Penanganan')
@section('name', Auth::user()->nama ?: Auth::user()->username)
@section('initial', strtoupper(substr(Auth::user()->username, 0, 1)))

@push('scripts')<script src="{{ asset('js/utama.js') }}" defer></script>@endpush
@push('styles')
<link rel="stylesheet" href="{{ asset('css/utama.css') }}">
<link rel="stylesheet" href="{{ asset('css/pengaduan.css') }}">
@endpush

@section('content')
<div class="master-page">
  <div class="ph"><div><h1>Penanganan pengaduan</h1><p>Perbarui progres dan dokumentasi penanganan.</p></div></div>
  <div class="card master-data-card">
    <form class="master-filter-form complaint-filter complaint-filter-six" method="GET" action="{{ Auth::user()->role === 'petugas' ? route('petugas.pengaduan.daftar') : route('admin.transaksi.handling') }}" data-filter-form>
      <div class="search-field"><label class="form-label" for="handling-search">Pencarian pengaduan</label><input id="handling-search" class="in form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor, pelapor, judul, atau lokasi"></div>
      <div class="field"><label class="form-label" for="handling-category">Filter kategori</label><select id="handling-category" class="in form-select" name="kategori"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->idkategori }}" @selected(request('kategori')==$category->idkategori)>{{ $category->ket_kategori }}</option>@endforeach</select></div>
      <div class="field"><label class="form-label" for="handling-status">Filter status</label><select id="handling-status" class="in form-select" name="status"><option value="">Semua status</option><option value="ditugaskan" @selected(request('status')==='ditugaskan')>Ditugaskan</option><option value="diproses" @selected(request('status')==='diproses')>Diproses</option><option value="dikerjakan" @selected(request('status')==='dikerjakan')>Dikerjakan</option></select></div>
      <div class="field"><label class="form-label" for="handling-date">Tanggal pengaduan</label><input id="handling-date" class="in form-control" type="date" name="tanggal" value="{{ request('tanggal') }}"></div>
      <div class="field"><label class="form-label" for="handling-sort">Urutkan berdasarkan</label><select id="handling-sort" class="in form-select" name="sort"><option value="latest" @selected(request('sort','latest')==='latest')>Terbaru</option><option value="oldest" @selected(request('sort')==='oldest')>Terlama</option></select></div>
      <div class="field master-filter-reset"><label class="form-label" aria-hidden="true">&nbsp;</label><button class="btn btn-outline-secondary out" type="button" data-master-reset="{{ Auth::user()->role === 'petugas' ? route('petugas.pengaduan.daftar') : route('admin.transaksi.handling') }}">Reset</button></div>
    </form>
    <p class="master-filter-summary">Menampilkan {{ $reports->count() }} dari {{ $reports->total() }} penanganan</p>
    <div class="tw">
      <table>
        <thead><tr><th>Nomor</th><th>Siswa</th><th>Lokasi</th><th>Petugas</th><th>Progres</th><th>Status</th><th style="width:130px"></th></tr></thead>
        <tbody>
        @forelse($reports as $report)
          @php
            $aspirasi = $report->aspirasi;
            $canProgress = Auth::user()->role === 'admin' || (int) $aspirasi->idpetugas === (int) (Auth::user()->petugas->idpetugas ?? 0);
          @endphp
          <tr>
            <td><b>{{ $report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan }}</b></td>
            <td>{{ $report->siswa->nama ?? '-' }}</td>
            <td>{{ $report->Lokasi }}</td>
            <td>{{ $aspirasi->petugas->nama ?? '-' }}</td>
            <td><div class="progress-track"><i style="width:{{ $aspirasi->progress ?? 0 }}%"></i></div><small>{{ $aspirasi->progress ?? 0 }}%</small></td>
            <td><span class="badge w">{{ str_replace('_',' ',ucfirst($aspirasi->status)) }}</span></td>
            <td>
              <div class="master-actions">
                <a class="master-icon-btn master-view" href="{{ Auth::user()->role === 'admin' ? route('admin.pengaduan.show', $report) : route('petugas.pengaduan.show', $report) }}" title="Detail"><svg class="i"><use href="#i-eye"/></svg></a>
                @if($canProgress)
                  <button class="master-icon-btn master-edit" type="button" data-open="p-{{ $report->idPelaporan }}" title="Perbarui"><svg class="i"><use href="#i-edit"/></svg></button>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7"><div class="empty"><b>Tidak ada penanganan aktif</b>Pengaduan ditugaskan akan muncul di sini.</div></td></tr>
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
    $canProgress = Auth::user()->role === 'admin' || (int) $aspirasi->idpetugas === (int) (Auth::user()->petugas->idpetugas ?? 0);
  @endphp
  @if($canProgress)
  <div class="ov" id="p-{{ $report->idPelaporan }}">
    <div class="md">
      <h3>Perbarui progres</h3>
      <form method="POST" enctype="multipart/form-data" action="{{ Auth::user()->role === 'petugas' ? route('petugas.pengaduan.progress', $report) : route('admin.transaksi.progress', $report) }}">
        @csrf
        <div class="field"><label>Progres (%)</label><input class="in" type="number" name="progress" min="1" max="99" value="{{ $aspirasi->progress ?: 10 }}" required></div>
        <div class="field"><label>Catatan perkembangan</label><textarea class="in" name="progress_note" rows="3" required>{{ $aspirasi->progress_note }}</textarea></div>
        <div class="field"><label>Foto sebelum/dokumentasi</label><input class="in" type="file" name="foto_sebelum[]" accept=".jpg,.jpeg,.png,.webp" data-image-preview multiple><small>Pilih hingga 5 foto JPG, PNG, atau WEBP; maksimal 4 MB per foto.</small><div class="image-upload-preview" data-image-preview-container hidden></div></div>
        <div class="ac"><button type="button" class="btn out" data-close>Batal</button><button class="btn" type="submit">Simpan progres</button></div>
      </form>
    </div>
  </div>
  @endif
@endforeach
@endpush
@push('scripts')<script src="{{ asset('js/pratinjau-gambar.js') }}" defer></script>@endpush
