@extends('layouts.app')
@section('title','Penugasan Pengaduan')
@section('role','admin')
@section('role_label','Admin')
@section('crumb','Transaksi / Penugasan')
@section('name','Admin Sekolah')
@section('initial','A')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/utama.css') }}">
<link rel="stylesheet" href="{{ asset('css/pengaduan.css') }}">
@endpush

@section('content')
<div class="master-page">
  <div class="ph"><div><h1>Penugasan pengaduan</h1><p>Tetapkan petugas untuk pengaduan yang sudah diterima.</p></div></div>
  <div class="card master-data-card">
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
