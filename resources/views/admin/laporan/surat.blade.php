<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Laporan Pengaduan Sarana | {{ $sekolah['nama'] }}</title>
<link rel="icon" href="{{ asset('images/smk-ti.png') }}">
<link rel="stylesheet" href="{{ asset('css/laporan.css') }}">
</head>
<body class="surat-page">

{{-- ===== BILAH ALAT (tidak ikut tercetak) ===== --}}
<form class="toolbar no-print" method="get" action="{{ url()->current() }}">
  @if (!empty($filter['id']))<input type="hidden" name="id" value="{{ $filter['id'] }}">@endif
  <div class="toolbar-fields">
    <label>Dari<input type="date" name="dari" value="{{ $filter['dari'] }}"></label>
    <label>Sampai<input type="date" name="sampai" value="{{ $filter['sampai'] }}"></label>
    <label>Kategori
      <select name="kategori">
        <option value="">Semua kategori</option>
        @foreach ($kategoriList as $k)
          <option value="{{ $k->id }}" @selected((string) $filter['kategori'] === (string) $k->id)>{{ $k->nama }}</option>
        @endforeach
      </select>
    </label>
    <label>Status
      <select name="status">
        <option value="">Semua status</option>
        @foreach (['baru' => 'Baru', 'proses' => 'Diproses', 'selesai' => 'Selesai'] as $nilai => $teks)
          <option value="{{ $nilai }}" @selected($filter['status'] === $nilai)>{{ $teks }}</option>
        @endforeach
      </select>
    </label>
  </div>
  <div class="toolbar-actions">
    <button type="submit" class="btn">Terapkan</button>
    <button type="button" class="btn btn-solid" onclick="window.print()">Cetak surat</button>
  </div>
</form>

{{-- ===== HALAMAN 1: SURAT ===== --}}
<main class="sheet">

  {{-- Kop surat --}}
  <header class="kop">
    <img class="kop-logo" src="{{ asset('images/smk-ti.png') }}" width="88" height="88" alt="Logo {{ $sekolah['nama'] }}">
    <div class="kop-teks">
      <p class="kop-induk">{{ $sekolah['induk'] }}</p>
      <h1>{{ $sekolah['nama'] }}</h1>
      @if ($sekolah['alamat'])<p class="kop-info">{{ $sekolah['alamat'] }}</p>@endif
      @if ($sekolah['kontak'])<p class="kop-info">{{ $sekolah['kontak'] }}</p>@endif
    </div>
    <span class="kop-spacer" aria-hidden="true"></span>
  </header>

  {{-- Nomor, lampiran, perihal, dan tanggal --}}
  <section class="meta">
    <table>
      <tr><td>Nomor</td><td>:</td><td>{{ $nomor }}</td></tr>
      <tr><td>Lampiran</td><td>:</td><td>1 (satu) berkas rincian aspirasi</td></tr>
      <tr><td>Perihal</td><td>:</td><td><b>Laporan Pengaduan Sarana dan Prasarana Sekolah</b></td></tr>
    </table>
    <p class="meta-tanggal">Cimahi, {{ $tanggalSurat }}</p>
  </section>

  <section class="tujuan">
    <p>Yth. Kepala {{ $sekolah['nama'] }}</p>
    <p>di Tempat</p>
  </section>

  <section class="isi">
    <p>Dengan hormat,</p>
    <p>Sehubungan dengan pengelolaan sarana dan prasarana sekolah, bersama ini kami sampaikan laporan pengaduan (aspirasi) siswa yang tercatat pada Aplikasi Pengaduan Sarana Sekolah untuk periode <b>{{ $periodeTeks }}</b>. Ringkasan laporan adalah sebagai berikut.</p>

    <h2>A. Ringkasan Status</h2>
    <div class="stat-grid">
      <div class="stat"><b>{{ $ringkasan['total'] }}</b><small>Total aspirasi</small></div>
      <div class="stat"><b>{{ $ringkasan['baru'] }}</b><small>Baru</small></div>
      <div class="stat"><b>{{ $ringkasan['proses'] }}</b><small>Diproses</small></div>
      <div class="stat"><b>{{ $ringkasan['selesai'] }}</b><small>Selesai</small></div>
    </div>
    <div class="progres" role="img" aria-label="Tingkat penyelesaian {{ $ringkasan['persen'] }} persen">
      <i style="width: {{ $ringkasan['persen'] }}%"></i>
    </div>
    <p class="catatan">Tingkat penyelesaian: <b>{{ $ringkasan['persen'] }}%</b>.
      @if ($ringkasan['total'])
        Dari {{ $ringkasan['total'] }} aspirasi, {{ $ringkasan['selesai'] }} telah diselesaikan, {{ $ringkasan['proses'] }} sedang diproses, dan {{ $ringkasan['baru'] }} menunggu tindak lanjut.
      @else
        Belum ada aspirasi pada periode ini.
      @endif
    </p>

    <h2>B. Rekapitulasi per Kategori</h2>
    <table class="tabel tabel-rekap">
      <thead><tr><th class="c">No</th><th>Kategori sarana</th><th class="c">Jumlah</th><th class="c">Selesai</th><th class="c">Penyelesaian</th></tr></thead>
      <tbody>
        @forelse ($perKategori as $i => $k)
          <tr>
            <td class="c">{{ $i + 1 }}</td>
            <td>{{ $k->nama }}</td>
            <td class="c">{{ $k->jumlah }}</td>
            <td class="c">{{ $k->selesai }}</td>
            <td class="c">{{ $k->jumlah ? round($k->selesai / $k->jumlah * 100) : 0 }}%</td>
          </tr>
        @empty
          <tr><td colspan="5" class="kosong">Tidak ada data pada periode ini.</td></tr>
        @endforelse
      </tbody>
    </table>

    <p>Rincian setiap aspirasi, termasuk umpan balik dan status penyelesaiannya, kami lampirkan pada halaman berikutnya.</p>
    <p>Demikian laporan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.</p>
  </section>

  {{-- Tanda tangan --}}
  <section class="ttd">
    <div>
      <p>Mengetahui,</p>
      <p>Kepala {{ $sekolah['nama'] }}</p>
      <div class="ruang"></div>
      <p class="nama">{{ $sekolah['kepsek'] ?: '..............................' }}</p>
      <p class="nip">NIP. {{ $sekolah['nip_kepsek'] ?: '..............................' }}</p>
    </div>
    <div>
      <p>Cimahi, {{ $tanggalSurat }}</p>
      <p>{{ $penandatangan['jabatan'] }}</p>
      <div class="ruang"></div>
      <p class="nama">{{ $penandatangan['nama'] ?: '..............................' }}</p>
    </div>
  </section>
</main>

{{-- ===== HALAMAN LAMPIRAN: RINCIAN ASPIRASI ===== --}}
<section class="sheet lampiran">
  <header class="lampiran-head">
    <h2>LAMPIRAN</h2>
    <p>Rincian Aspirasi Sarana dan Prasarana, periode {{ $periodeTeks }}</p>
    <p class="muted">Nomor surat: {{ $nomor }}</p>
  </header>

  <table class="tabel">
    <thead>
      <tr>
        <th class="c">No</th><th>Tanggal</th><th>Nomor Pengaduan</th><th>Siswa</th><th>Kategori dan lokasi</th><th>Keterangan</th><th class="c">Status</th><th>Umpan balik</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($data as $i => $r)
        <tr>
          <td class="c">{{ $i + 1 }}</td>
          <td class="nowrap">{{ $r->tanggal?->format('d/m/Y') }}</td>
          <td><b>{{ $r->nomor_pengaduan }}</b></td>
          <td>
            <b>{{ $r->siswa }}</b>
            @if ($r->nis !== '-')<small>NIS: {{ $r->nis }}</small>@endif
            @if ($r->kelas)<small>{{ $r->kelas }}</small>@endif
          </td>
          <td><b>{{ $r->kategori }}</b><small>{{ $r->lokasi }}</small></td>
          <td>{{ $r->ket }}</td>
          <td class="c"><span class="st st-{{ $r->status_kode }}">{{ $r->status_label }}</span></td>
          <td>{{ $r->feedback ?: '-' }}@if ($r->petugas)<small>Petugas: {{ $r->petugas }}</small>@endif</td>
        </tr>
      @empty
        <tr><td colspan="8" class="kosong">Tidak ada aspirasi pada periode dan filter yang dipilih.</td></tr>
      @endforelse
    </tbody>
  </table>

  <p class="total-baris">Jumlah aspirasi: <b>{{ $ringkasan['total'] }}</b></p>
</section>

<p class="cetak-info">Dicetak dari Aplikasi Pengaduan Sarana Sekolah pada {{ $dicetak }}</p>

</body>
</html>