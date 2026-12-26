<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Laporan Pengaduan Sarana | <?php echo e($sekolah['nama']); ?></title>
<link rel="icon" href="<?php echo e(asset('images/smk-ti.png')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/laporan.css')); ?>">
</head>
<body class="surat-page">


<form class="toolbar no-print" method="get" action="<?php echo e(url()->current()); ?>">
  <?php if(!empty($filter['id'])): ?><input type="hidden" name="id" value="<?php echo e($filter['id']); ?>"><?php endif; ?>
  <div class="toolbar-fields">
    <label>Dari<input type="date" name="dari" value="<?php echo e($filter['dari']); ?>"></label>
    <label>Sampai<input type="date" name="sampai" value="<?php echo e($filter['sampai']); ?>"></label>
    <label>Kategori
      <select name="kategori">
        <option value="">Semua kategori</option>
        <?php $__currentLoopData = $kategoriList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($k->id); ?>" <?php if((string) $filter['kategori'] === (string) $k->id): echo 'selected'; endif; ?>><?php echo e($k->nama); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </label>
    <label>Status
      <select name="status">
        <option value="">Semua status</option>
        <?php $__currentLoopData = ['baru' => 'Baru', 'proses' => 'Diproses', 'selesai' => 'Selesai']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nilai => $teks): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($nilai); ?>" <?php if($filter['status'] === $nilai): echo 'selected'; endif; ?>><?php echo e($teks); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </label>
  </div>
  <div class="toolbar-actions">
    <button type="submit" class="btn">Terapkan</button>
    <button type="button" class="btn btn-solid" onclick="window.print()">Cetak surat</button>
  </div>
</form>


<main class="sheet">

  
  <header class="kop">
    <img class="kop-logo" src="<?php echo e(asset('images/smk-ti.png')); ?>" width="88" height="88" alt="Logo <?php echo e($sekolah['nama']); ?>">
    <div class="kop-teks">
      <p class="kop-induk"><?php echo e($sekolah['induk']); ?></p>
      <h1><?php echo e($sekolah['nama']); ?></h1>
      <?php if($sekolah['alamat']): ?><p class="kop-info"><?php echo e($sekolah['alamat']); ?></p><?php endif; ?>
      <?php if($sekolah['kontak']): ?><p class="kop-info"><?php echo e($sekolah['kontak']); ?></p><?php endif; ?>
    </div>
    <span class="kop-spacer" aria-hidden="true"></span>
  </header>

  
  <section class="meta">
    <table>
      <tr><td>Nomor</td><td>:</td><td><?php echo e($nomor); ?></td></tr>
      <tr><td>Lampiran</td><td>:</td><td>1 (satu) berkas rincian aspirasi</td></tr>
      <tr><td>Perihal</td><td>:</td><td><b>Laporan Pengaduan Sarana dan Prasarana Sekolah</b></td></tr>
    </table>
    <p class="meta-tanggal">Cimahi, <?php echo e($tanggalSurat); ?></p>
  </section>

  <section class="tujuan">
    <p>Yth. Kepala <?php echo e($sekolah['nama']); ?></p>
    <p>di Tempat</p>
  </section>

  <section class="isi">
    <p>Dengan hormat,</p>
    <p>Sehubungan dengan pengelolaan sarana dan prasarana sekolah, bersama ini kami sampaikan laporan pengaduan (aspirasi) siswa yang tercatat pada Aplikasi Pengaduan Sarana Sekolah untuk periode <b><?php echo e($periodeTeks); ?></b>. Ringkasan laporan adalah sebagai berikut.</p>

    <h2>A. Ringkasan Status</h2>
    <div class="stat-grid">
      <div class="stat"><b><?php echo e($ringkasan['total']); ?></b><small>Total aspirasi</small></div>
      <div class="stat"><b><?php echo e($ringkasan['baru']); ?></b><small>Baru</small></div>
      <div class="stat"><b><?php echo e($ringkasan['proses']); ?></b><small>Diproses</small></div>
      <div class="stat"><b><?php echo e($ringkasan['selesai']); ?></b><small>Selesai</small></div>
    </div>
    <div class="progres" role="img" aria-label="Tingkat penyelesaian <?php echo e($ringkasan['persen']); ?> persen">
      <i style="width: <?php echo e($ringkasan['persen']); ?>%"></i>
    </div>
    <p class="catatan">Tingkat penyelesaian: <b><?php echo e($ringkasan['persen']); ?>%</b>.
      <?php if($ringkasan['total']): ?>
        Dari <?php echo e($ringkasan['total']); ?> aspirasi, <?php echo e($ringkasan['selesai']); ?> telah diselesaikan, <?php echo e($ringkasan['proses']); ?> sedang diproses, dan <?php echo e($ringkasan['baru']); ?> menunggu tindak lanjut.
      <?php else: ?>
        Belum ada aspirasi pada periode ini.
      <?php endif; ?>
    </p>

    <h2>B. Rekapitulasi per Kategori</h2>
    <table class="tabel tabel-rekap">
      <thead><tr><th class="c">No</th><th>Kategori sarana</th><th class="c">Jumlah</th><th class="c">Selesai</th><th class="c">Penyelesaian</th></tr></thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $perKategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td class="c"><?php echo e($i + 1); ?></td>
            <td><?php echo e($k->nama); ?></td>
            <td class="c"><?php echo e($k->jumlah); ?></td>
            <td class="c"><?php echo e($k->selesai); ?></td>
            <td class="c"><?php echo e($k->jumlah ? round($k->selesai / $k->jumlah * 100) : 0); ?>%</td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="5" class="kosong">Tidak ada data pada periode ini.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <p>Rincian setiap aspirasi, termasuk umpan balik dan status penyelesaiannya, kami lampirkan pada halaman berikutnya.</p>
    <p>Demikian laporan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.</p>
  </section>

  
  <section class="ttd">
    <div>
      <p>Mengetahui,</p>
      <p>Kepala <?php echo e($sekolah['nama']); ?></p>
      <div class="ruang"></div>
      <p class="nama"><?php echo e($sekolah['kepsek'] ?: '..............................'); ?></p>
      <p class="nip">NIP. <?php echo e($sekolah['nip_kepsek'] ?: '..............................'); ?></p>
    </div>
    <div>
      <p>Cimahi, <?php echo e($tanggalSurat); ?></p>
      <p><?php echo e($penandatangan['jabatan']); ?></p>
      <div class="ruang"></div>
      <p class="nama"><?php echo e($penandatangan['nama'] ?: '..............................'); ?></p>
    </div>
  </section>
</main>


<section class="sheet lampiran">
  <header class="lampiran-head">
    <h2>LAMPIRAN</h2>
    <p>Rincian Aspirasi Sarana dan Prasarana, periode <?php echo e($periodeTeks); ?></p>
    <p class="muted">Nomor surat: <?php echo e($nomor); ?></p>
  </header>

  <table class="tabel">
    <thead>
      <tr>
        <th class="c">No</th><th>Tanggal</th><th>Nomor Pengaduan</th><th>Siswa</th><th>Kategori dan lokasi</th><th>Keterangan</th><th class="c">Status</th><th>Umpan balik</th>
      </tr>
    </thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td class="c"><?php echo e($i + 1); ?></td>
          <td class="nowrap"><?php echo e($r->tanggal?->format('d/m/Y')); ?></td>
          <td><b><?php echo e($r->nomor_pengaduan); ?></b></td>
          <td>
            <b><?php echo e($r->siswa); ?></b>
            <?php if($r->nis !== '-'): ?><small>NIS: <?php echo e($r->nis); ?></small><?php endif; ?>
            <?php if($r->kelas): ?><small><?php echo e($r->kelas); ?></small><?php endif; ?>
          </td>
          <td><b><?php echo e($r->kategori); ?></b><small><?php echo e($r->lokasi); ?></small></td>
          <td><?php echo e($r->ket); ?></td>
          <td class="c"><span class="st st-<?php echo e($r->status_kode); ?>"><?php echo e($r->status_label); ?></span></td>
          <td><?php echo e($r->feedback ?: '-'); ?><?php if($r->petugas): ?><small>Petugas: <?php echo e($r->petugas); ?></small><?php endif; ?></td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="8" class="kosong">Tidak ada aspirasi pada periode dan filter yang dipilih.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <p class="total-baris">Jumlah aspirasi: <b><?php echo e($ringkasan['total']); ?></b></p>
</section>

<p class="cetak-info">Dicetak dari Aplikasi Pengaduan Sarana Sekolah pada <?php echo e($dicetak); ?></p>

</body>
</html><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\admin\laporan\surat.blade.php ENDPATH**/ ?>