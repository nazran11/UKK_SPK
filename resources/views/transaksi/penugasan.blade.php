@extends('layouts.app')
@section('title','Penugasan Pengaduan')
@section('role','admin')
@section('role_label','Admin')
@section('crumb','Transaksi / Penugasan')
@section('name','Admin Sekolah')
@section('initial','A')

@push('scripts')<script src="{{ asset('js/utama.js') }}" defer></script>@endpush
@push('styles')
<link rel="stylesheet" href="{{ asset('css/utama.css') }}">
<link rel="stylesheet" href="{{ asset('css/pengaduan.css') }}">
@endpush

@section('content')
<div class="master-page">
  <div class="ph"><div><h1>Penugasan pengaduan</h1><p>Tetapkan petugas untuk pengaduan yang sudah diterima.</p></div></div>
  <div class="card master-data-card">
    <form class="master-filter-form complaint-filter complaint-filter-seven" method="GET" action="{{ route('admin.transaksi.assignment') }}" data-filter-form>
      <div class="search-field"><label class="form-label" for="assignment-search">Pencarian pengaduan</label><input id="assignment-search" class="in form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor, pelapor, judul, atau lokasi"></div>
      <div class="field"><label class="form-label" for="assignment-category">Filter kategori</label><select id="assignment-category" class="in form-select" name="kategori"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->idkategori }}" @selected(request('kategori')==$category->idkategori)>{{ $category->ket_kategori }}</option>@endforeach</select></div>
      <div class="field"><label class="form-label" for="assignment-status">Filter status</label><select id="assignment-status" class="in form-select" name="status"><option value="">Semua status</option><option value="menunggu_penugasan" @selected(request('status')==='menunggu_penugasan')>Menunggu penugasan</option><option value="ditugaskan" @selected(request('status')==='ditugaskan')>Ditugaskan</option></select></div>
      <div class="field"><label class="form-label" for="assignment-officer">Filter petugas</label><select id="assignment-officer" class="in form-select" name="petugas"><option value="">Semua petugas</option>@foreach($petugas as $officer)<option value="{{ $officer->idpetugas }}" @selected(request('petugas')==$officer->idpetugas)>{{ $officer->nama }}</option>@endforeach</select></div>
      <div class="field"><label class="form-label" for="assignment-date">Tanggal</label><input id="assignment-date" class="in form-control" type="date" name="tanggal" value="{{ request('tanggal') }}"></div>
      <div class="field"><label class="form-label" for="assignment-sort">Urutkan berdasarkan</label><select id="assignment-sort" class="in form-select" name="sort"><option value="latest" @selected(request('sort','latest')==='latest')>Terbaru</option><option value="oldest" @selected(request('sort')==='oldest')>Terlama</option></select></div>
      <div class="field master-filter-reset"><label class="form-label" aria-hidden="true">&nbsp;</label><button class="btn btn-outline-secondary out" type="button" data-master-reset="{{ route('admin.transaksi.assignment') }}">Reset</button></div>
    </form>
    <p class="master-filter-summary">Menampilkan {{ $reports->count() }} dari {{ $reports->total() }} penugasan</p>
    <div class="tw"><table>
      <thead><tr><th>Nomor</th><th>Pengaduan</th><th>Lokasi</th><th>Status</th><th>Petugas saat ini</th><th style="width:70px"></th></tr></thead>
      <tbody>
      @forelse($reports as $report)
        @php $aspirasi = $report->aspirasi; @endphp
        <tr>
          <td><b>{{ $report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan }}</b></td>
          <td>{{ $report->judul ?: $report->Ket }}</td>
          <td>{{ $report->Lokasi }}</td>
          <td><span class="badge w">{{ str_replace('_',' ',ucfirst($aspirasi->status)) }}</span></td>
          <td>{{ $aspirasi->petugas->nama ?? '-' }}</td>
          <td><button class="master-icon-btn master-edit" type="button" data-open="a-{{ $report->idPelaporan }}" title="Tugaskan"><svg class="i"><use href="#i-edit"/></svg></button></td>
        </tr>
      @empty
        <tr><td colspan="6"><div class="empty"><b>Tidak ada pengaduan untuk ditugaskan</b>Pengaduan akan muncul setelah diverifikasi.</div></td></tr>
      @endforelse
      </tbody>
    </table></div>
    @if($reports->hasPages())<div class="master-pagination">{{ $reports->links() }}</div>@endif
  </div>
</div>
@endsection

@push('modals')
@foreach($reports as $report)
  <div class="ov" id="a-{{ $report->idPelaporan }}">
    <div class="md">
      <h3>Tetapkan petugas</h3>
      <p>{{ $report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan }}</p>
      <form method="POST" action="{{ route('admin.transaksi.assign', $report) }}">
        @csrf
        <div class="field"><label>Petugas</label><select class="in" name="idpetugas" required><option value="">Pilih petugas</option>@foreach($petugas as $staff)<option value="{{ $staff->idpetugas }}" @selected($report->aspirasi->idpetugas == $staff->idpetugas)>{{ $staff->nama }} · {{ $staff->hak ?: 'Petugas' }}</option>@endforeach</select></div>
        <div class="field"><label>Catatan penugasan</label><textarea class="in" name="catatan" rows="3">{{ $report->aspirasi->feedback }}</textarea></div>
        <div class="ac"><button type="button" class="btn out" data-close>Batal</button><button class="btn" type="submit">Simpan penugasan</button></div>
      </form>
    </div>
  </div>
@endforeach
@endpush
