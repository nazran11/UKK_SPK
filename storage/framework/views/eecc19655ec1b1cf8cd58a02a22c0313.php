<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pengaduan Sarana Sekolah | SMK TI Pembangunan Cimahi</title>
<meta name="description" content="Sampaikan, tangani, dan pantau aspirasi tentang sarana dan prasarana SMK TI Pembangunan Cimahi bersama siswa, petugas, dan admin.">
<link rel="icon" href="<?php echo e(asset('images/smk-ti.png')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('vendor/swiper/swiper-bundle.min.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/beranda.css')); ?>">
</head>
<body class="landing-page">
<div class="progress" aria-hidden="true"><i></i></div>
<?php echo $__env->make('partials.icons', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<header class="nav">
  <div class="wrap nav-inner">
    <a class="brand" href="#beranda">
      <img src="<?php echo e(asset('images/smk-ti.png')); ?>" width="44" height="44" alt="Logo SMK TI Pembangunan Cimahi">
      <span><b>Pengaduan Sarana Sekolah</b><small>SMK TI Pembangunan Cimahi</small></span>
    </a>
    <button class="menu-btn" type="button" data-menu aria-expanded="false" aria-controls="nav-links" aria-label="Buka menu"><svg class="i"><use href="#i-menu"/></svg></button>
    <nav class="nav-links" id="nav-links" aria-label="Navigasi utama">
      <a href="#beranda">Beranda</a>
      <a href="#tentang">Tentang</a>
      <a href="#demo">Demo</a>
      <a href="#peran">Peran</a>
      <a href="#alur">Alur</a>
      <a href="#faq">FAQ</a>
      <a class="btn btn-small" href="<?php echo e(route('login')); ?>">Masuk</a>
    </nav>
  </div>
</header>

<main id="main">


<section class="hero" id="beranda">
  <div class="wrap hero-grid">
    <div class="hero-text">
      <p class="kicker">Aplikasi Pengaduan Sarana Sekolah</p>
      <h1>Aspirasi sarana sekolah, dari siswa sampai selesai ditangani.</h1>

      <div class="hero-leads" aria-live="polite">
        <p class="lead" data-hero-lead="siswa">Sampaikan kerusakan atau masukan tentang sarana sekolah lewat form, lalu pantau status, umpan balik, dan histori laporan Anda.</p>
        <p class="lead" data-hero-lead="petugas" hidden>Terima tugas penanganan dari admin, perbarui progres perbaikan, dan catat penyelesaiannya sampai tuntas.</p>
        <p class="lead" data-hero-lead="admin" hidden>Kelola seluruh aspirasi: verifikasi, tugaskan petugas, beri umpan balik, ubah status, dan susun laporan.</p>
      </div>

      <div class="actions">
        <a class="btn" href="<?php echo e(route('login')); ?>">Masuk ke Aplikasi<svg class="i"><use href="#i-arrow"/></svg></a>
        <a class="btn btn-line" href="#alur">Lihat Alur</a>
      </div>

      <div class="role-pick" role="tablist" aria-label="Lihat tampilan sebagai">
        <span class="role-lbl">Lihat sebagai</span>
        <button class="on" type="button" role="tab" aria-selected="true" data-hero-role="siswa">Siswa</button>
        <button type="button" role="tab" aria-selected="false" data-hero-role="petugas">Petugas</button>
        <button type="button" role="tab" aria-selected="false" data-hero-role="admin">Admin</button>
      </div>
      <div class="rot" aria-hidden="true"><i></i></div>
    </div>

    <div class="hero-ui">
      <div class="win">
        <div class="win-bar"><i></i><i></i><i></i><span>Contoh tampilan: <b data-win-title>Pengaduan Saya</b></span></div>
        <div class="win-body">
          <div class="win-panel on" data-hero-panel="siswa" data-title="Pengaduan Saya">
            <div class="w-row"><div><b>AC tidak dingin</b><small>Laboratorium komputer</small></div><span class="badge" data-s="Diproses">Diproses</span></div>
            <div class="w-row"><div><b>Keran bocor</b><small>Toilet lantai 2</small></div><span class="badge" data-s="Baru">Baru</span></div>
            <div class="w-row"><div><b>Kursi patah</b><small>XI RPL 1</small></div><span class="badge" data-s="Selesai">Selesai</span></div>
            <div class="w-prog"><small>Progres perbaikan: AC tidak dingin</small><div class="w-dots"><i class="d"></i><i class="d"></i><i class="n"></i><i></i></div></div>
          </div>
          <div class="win-panel" data-hero-panel="petugas" data-title="Tugas Saya">
            <div class="w-stats"><div><b>2</b><small>Baru</small></div><div><b>1</b><small>Dikerjakan</small></div><div><b>4</b><small>Selesai</small></div></div>
            <div class="w-row"><div><b>AC tidak dingin</b><small>Laboratorium komputer</small></div><span class="pill solid">Selesaikan</span></div>
            <div class="w-row"><div><b>Keran bocor</b><small>Toilet lantai 2</small></div><span class="pill">Mulai</span></div>
            <div class="w-row"><div><b>Engsel gerbang</b><small>Gerbang sekolah</small></div><span class="pill">Mulai</span></div>
          </div>
          <div class="win-panel" data-hero-panel="admin" data-title="Daftar Aspirasi">
            <div class="w-chips"><span class="on">Semua</span><span>Baru</span><span>Diproses</span><span>Selesai</span></div>
            <div class="w-row"><div><b>Keran bocor</b><small>Siswa B, Sanitasi</small></div><span class="pill solid">Tugaskan</span></div>
            <div class="w-row"><div><b>AC tidak dingin</b><small>Siswa A, Kelistrikan</small></div><span class="badge" data-s="Diproses">Diproses</span></div>
            <div class="w-row"><div><b>Kursi patah</b><small>Siswa C, Ruang kelas</small></div><span class="badge" data-s="Selesai">Selesai</span></div>
            <p class="w-note">Saring per tanggal, bulan, siswa, atau kategori.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<?php
    // DAFTAR FOTO SLIDER: ganti atau tambah baris sesuai kebutuhan.
    // 'gambar' = lokasi file di folder public. Foto yang filenya tidak ada akan dilewati.
    $slides = [
        ['gambar' => 'images/gedung-ti.jpg',      'judul' => 'Gedung SMK TI Pembangunan Cimahi', 'ket' => 'Tampak depan sekolah'],
        ['gambar' => 'images/slider/toilet.jpeg', 'judul' => 'Fasilitas Toilet',                 'ket' => 'Kondisi fasilitas sanitasi sekolah'],
        ['gambar' => 'images/slider/taman.jpeg',  'judul' => 'Taman Sekolah',                    'ket' => 'Area lingkungan sekolah'],
        ['gambar' => 'images/slider/lab.jpeg',    'judul' => 'Laboratorium',                     'ket' => 'Fasilitas kegiatan belajar dan praktik'],
    ];
    $slides = array_filter($slides, fn ($s) => file_exists(public_path($s['gambar'])));
?>
<?php if(count($slides)): ?>
<section class="galeri" aria-label="Galeri foto sekolah">
  <div class="wrap">
    <div class="slider swiper reveal">
      <div class="swiper-wrapper">
        <?php $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="swiper-slide">
          <img src="<?php echo e(asset($s['gambar'])); ?>" alt="<?php echo e($s['judul']); ?>">
          <div class="slide-caption"><b><?php echo e($s['judul']); ?></b><span><?php echo e($s['ket']); ?></span></div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
      <?php if(count($slides) > 1): ?>
        <div class="swiper-button-prev" aria-label="Foto sebelumnya"></div>
        <div class="swiper-button-next" aria-label="Foto berikutnya"></div>
        <div class="swiper-pagination"></div>
      <?php endif; ?>
    </div>
    <p class="hint">Klik foto untuk memperbesar.</p>
  </div>
</section>
<?php endif; ?>


<section class="section" id="tentang">
  <div class="wrap two-col">
    <div class="reveal">
      <span class="eyebrow">01 Tentang</span>
      <h2>Tiga peran, satu alur penanganan yang jelas</h2>
      <p class="lead">Fasilitas sekolah dipakai setiap hari. Aplikasi ini mempertemukan siswa yang melapor, admin yang mengelola, dan petugas yang memperbaiki, sehingga setiap aspirasi tercatat dan dapat dipantau sampai selesai.</p>
    </div>
    <ul class="facts reveal-group">
      <li class="reveal"><span class="icon"><svg class="i"><use href="#i-user"/></svg></span><div><b>Siswa menyampaikan</b><p>Mengirim pengaduan atau masukan tentang sarana dan prasarana, lalu memantau perkembangannya.</p></div></li>
      <li class="reveal"><span class="icon"><svg class="i"><use href="#i-shield"/></svg></span><div><b>Admin mengelola</b><p>Memverifikasi aspirasi, menugaskan petugas, memberi umpan balik, dan menetapkan status.</p></div></li>
      <li class="reveal"><span class="icon"><svg class="i"><use href="#i-tool"/></svg></span><div><b>Petugas menangani</b><p>Menerima tugas, memperbarui progres perbaikan, dan mencatat penyelesaian.</p></div></li>
    </ul>
  </div>
</section>


<section class="section section-white" id="demo">
  <div class="wrap">
    <div class="section-head reveal">
      <span class="eyebrow">02 Coba Langsung</span>
      <h2>Rasakan alurnya dari tiga sisi</h2>
      <p>Pilih peran, lalu coba. Demo ini hanya simulasi dan data tidak disimpan.</p>
    </div>

    <div class="tabs tabs-wide reveal" data-tabs>
      <div class="tab-list" role="tablist" aria-label="Pilih peran">
        <button class="on" type="button" role="tab" aria-selected="true" data-tab="form"><b>Siswa</b><small>Form Aspirasi</small></button>
        <button type="button" role="tab" aria-selected="false" data-tab="tugas"><b>Petugas</b><small>Penanganan</small></button>
        <button type="button" role="tab" aria-selected="false" data-tab="umpan"><b>Admin</b><small>Umpan Balik</small></button>
      </div>

      
      <div class="tab-panel on" id="tab-form" role="tabpanel">
        <p class="tab-intro">Siswa menyampaikan pengaduan atau masukan terkait sarana dan prasarana. Isi form, dan lihat pratinjaunya berubah.</p>
        <div class="demo">
          <form class="card" data-form novalidate>
            <p class="card-label">Form aspirasi</p>
            <div class="fld"><label for="f-kat">Kategori sarana</label>
              <select id="f-kat" name="kat" required><option value="">Pilih kategori</option><option>Ruang kelas</option><option>Laboratorium</option><option>Kelistrikan</option><option>Sanitasi</option><option>Perpustakaan</option><option>Area umum</option></select>
              <span class="err">Pilih kategori sarana.</span></div>
            <div class="fld"><label for="f-lok">Lokasi</label>
              <input id="f-lok" name="lok" type="text" maxlength="60" placeholder="Contoh: Toilet lantai 2" required>
              <span class="err">Isi lokasi yang dilaporkan.</span></div>
            <div class="fld"><label for="f-ket">Keterangan</label>
              <textarea id="f-ket" name="ket" maxlength="200" placeholder="Jelaskan kondisi kerusakan atau masukan Anda" required></textarea>
              <small><span class="err">Tulis keterangan aspirasi.</span><span data-count>0/200</span></small></div>
            <div class="form-actions"><button class="btn" type="submit">Kirim aspirasi</button><button class="btn btn-outline" type="reset">Atur ulang</button></div>
          </form>
          <div class="card preview">
            <p class="card-label">Pratinjau aspirasi</p>
            <div class="card-head"><h3>Aspirasi baru</h3><span class="badge" data-s="Draf" data-pv-badge>Draf</span></div>
            <dl class="info">
              <div><dt>Siswa</dt><dd>Nama siswa dan NIS</dd></div>
              <div><dt>Kategori</dt><dd class="kosong" data-pv="kat">Belum dipilih</dd></div>
              <div><dt>Lokasi</dt><dd class="kosong" data-pv="lok">Belum diisi</dd></div>
              <div><dt>Keterangan</dt><dd class="kosong" data-pv="ket">Keterangan akan tampil di sini.</dd></div>
            </dl>
          </div>
        </div>
      </div>

      
      <div class="tab-panel" id="tab-tugas" role="tabpanel" hidden>
        <p class="tab-intro">Petugas menerima tugas dari admin dan memperbarui progres perbaikan. Tekan tahap penanganan, dan lihat riwayatnya berubah.</p>
        <div class="demo" data-sim>
          <div class="card">
            <p class="card-label">Tampilan petugas</p>
            <h3>Tugas Saya</h3>
            <dl class="info">
              <div><dt>Pengaduan</dt><dd>AC tidak dingin</dd></div>
              <div><dt>Lokasi</dt><dd>Laboratorium komputer</dd></div>
              <div><dt>Keterangan</dt><dd>AC tidak dingin sejak awal pekan</dd></div>
              <div><dt>Ditugaskan oleh</dt><dd>Admin</dd></div>
            </dl>
            <p class="card-sub">Perbarui progres penanganan</p>
            <div class="seg" role="group" aria-label="Ubah progres penanganan">
              <button type="button" data-set="Ditugaskan" data-level="1" data-fb="Tugas diterima dan siap dikerjakan." aria-pressed="false">Diterima</button>
              <button type="button" class="on" data-set="Dikerjakan" data-level="2" data-fb="Perbaikan sedang dikerjakan di lokasi." aria-pressed="true">Dikerjakan</button>
              <button type="button" data-set="Selesai" data-level="3" data-fb="Perbaikan selesai dan sudah diuji." aria-pressed="false">Selesai</button>
            </div>
          </div>
          <div class="card">
            <p class="card-label">Riwayat penanganan</p>
            <div class="card-head"><h3>AC tidak dingin</h3><span class="badge" data-badge data-s="Dikerjakan">Dikerjakan</span></div>
            <ol class="track">
              <li class="done">Tugas diterima</li>
              <li class="now">Perbaikan dikerjakan</li>
              <li>Perbaikan selesai</li>
            </ol>
            <div class="feedback"><b>Catatan penanganan</b><p data-feedback>Perbaikan sedang dikerjakan di lokasi.</p></div>
          </div>
        </div>
      </div>

      
      <div class="tab-panel" id="tab-umpan" role="tabpanel" hidden>
        <p class="tab-intro">Admin menugaskan petugas, memberi umpan balik, dan mengubah status penyelesaian. Ubah status, dan lihat tampilan siswa ikut berubah.</p>
        <div class="demo" data-sim>
          <div class="card">
            <p class="card-label">Tampilan admin</p>
            <h3>Umpan Balik Aspirasi</h3>
            <dl class="info">
              <div><dt>Siswa</dt><dd>Nama siswa dan NIS</dd></div>
              <div><dt>Kategori</dt><dd>Kelistrikan</dd></div>
              <div><dt>Lokasi</dt><dd>Laboratorium komputer</dd></div>
              <div><dt>Keterangan</dt><dd>AC tidak dingin sejak awal pekan</dd></div>
            </dl>
            <div class="fld fld-inline"><label for="f-ptg">Tugaskan petugas</label>
              <select id="f-ptg" data-assign><option>Petugas A</option><option>Petugas B</option><option>Petugas C</option></select></div>
            <p class="card-sub">Ubah status penyelesaian</p>
            <div class="seg" role="group" aria-label="Ubah status contoh aspirasi">
              <button type="button" data-set="Baru" data-level="1" data-fb="Aspirasi diterima dan menunggu ditinjau admin." aria-pressed="false">Baru</button>
              <button type="button" class="on" data-set="Diproses" data-level="3" data-fb="Perbaikan sedang dijadwalkan dan dikerjakan oleh petugas." aria-pressed="true">Diproses</button>
              <button type="button" data-set="Selesai" data-level="4" data-fb="Perbaikan selesai. Terima kasih atas laporannya." aria-pressed="false">Selesai</button>
            </div>
          </div>
          <div class="card">
            <p class="card-label">Tampilan siswa</p>
            <div class="card-head"><h3>AC tidak dingin</h3><span class="badge" data-badge data-s="Diproses">Diproses</span></div>
            <p class="assignee">Ditangani oleh <b data-assignee>Petugas A</b></p>
            <ol class="track">
              <li class="done">Aspirasi terkirim</li>
              <li class="done">Diverifikasi admin</li>
              <li class="now">Perbaikan berjalan</li>
              <li>Selesai</li>
            </ol>
            <div class="feedback"><b>Umpan balik admin</b><p data-feedback>Perbaikan sedang dijadwalkan dan dikerjakan oleh petugas.</p></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="section" id="peran">
  <div class="wrap">
    <div class="section-head reveal">
      <span class="eyebrow">03 Peran</span>
      <h2>Tugas dan menu setiap peran</h2>
      <p>Hak akses dibedakan agar setiap pengguna hanya melihat yang dibutuhkan.</p>
    </div>
    <div class="roles3 reveal-group">
      <?php $__currentLoopData = [
        ['i-user', 'Siswa', 'Pengirim aspirasi', 'Menyampaikan kondisi sarana sekolah dan memantau tindak lanjutnya.',
          ['Mengirim aspirasi lewat form (kategori, lokasi, keterangan)', 'Melihat status penyelesaian', 'Melihat umpan balik dan progres perbaikan', 'Melihat histori aspirasi'],
          ['Dashboard', 'Buat Pengaduan', 'Pengaduan Saya', 'Riwayat Pengaduan', 'Profil']],
        ['i-tool', 'Petugas', 'Pelaksana perbaikan', 'Menangani aspirasi yang ditugaskan oleh admin sampai selesai.',
          ['Melihat tugas dan pengaduan yang ditugaskan', 'Membuka detail tugas: lokasi dan kerusakan', 'Memperbarui progres penanganan', 'Mencatat penyelesaian dan melihat riwayat penanganan'],
          ['Dashboard', 'Tugas Saya', 'Pengaduan Ditugaskan', 'Detail Tugas', 'Riwayat Penanganan', 'Profil']],
        ['i-shield', 'Admin', 'Pengelola sistem', 'Mengelola data dan memastikan setiap aspirasi ditanggapi.',
          ['Mengelola data master: pengguna, siswa, petugas, kategori, lokasi, sarana', 'Memverifikasi aspirasi dan menugaskan petugas', 'Memberi umpan balik dan mengubah status', 'Menyaring daftar per tanggal, bulan, siswa, atau kategori', 'Menyusun laporan'],
          ['Dashboard', 'Data Master', 'Pengaduan', 'Transaksi', 'Laporan', 'Pengaturan']],
      ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <article class="role reveal">
        <span class="icon"><svg class="i"><use href="#<?php echo e($r[0]); ?>"/></svg></span>
        <small class="tag"><?php echo e($r[2]); ?></small>
        <h3><?php echo e($r[1]); ?></h3>
        <p><?php echo e($r[3]); ?></p>
        <ul class="list"><?php $__currentLoopData = $r[4]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($t); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
        <div class="menus" aria-label="Menu <?php echo e($r[1]); ?>"><?php $__currentLoopData = $r[5]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span><?php echo e($m); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
      </article>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
</section>


<section class="section section-white" id="akses">
  <div class="wrap">
    <div class="section-head reveal">
      <span class="eyebrow">04 Hak Akses</span>
      <h2>Perbandingan hak akses</h2>
      <p>Ringkasan apa yang dapat dilakukan masing-masing peran.</p>
    </div>
    <div class="table-box reveal">
      <div class="table-scroll">
        <table class="matrix">
          <thead><tr><th>Fitur</th><th>Siswa</th><th>Petugas</th><th>Admin</th></tr></thead>
          <tbody>
            <?php $__currentLoopData = [
              ['Mengirim aspirasi', 'y', 'n', 'n'],
              ['Melihat aspirasi', 'Miliknya', 'Ditugaskan', 'Semua'],
              ['Memverifikasi dan menugaskan petugas', 'n', 'n', 'y'],
              ['Memperbarui progres penanganan', 'n', 'y', 'y'],
              ['Memberi umpan balik', 'n', 'n', 'y'],
              ['Mengubah status penyelesaian', 'n', 'n', 'y'],
              ['Melihat histori', 'Miliknya', 'Penanganan', 'Semua'],
              ['Mengelola data master', 'n', 'n', 'y'],
              ['Menyusun laporan', 'n', 'n', 'y'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr><th scope="row"><?php echo e($r[0]); ?></th>
              <?php $__currentLoopData = [1, 2, 3]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <td><?php if($r[$c] === 'y'): ?><svg class="i yes" role="img" aria-label="Ya"><use href="#i-check"/></svg><?php elseif($r[$c] === 'n'): ?><span class="no" aria-label="Tidak">&mdash;</span><?php else: ?><span class="part"><?php echo e($r[$c]); ?></span><?php endif; ?></td>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>


<section class="section" id="alur">
  <div class="wrap">
    <div class="section-head reveal">
      <span class="eyebrow">05 Alur</span>
      <h2>Alur aspirasi</h2>
      <p>Lima tahap dari penyampaian sampai hasil dapat dipantau.</p>
    </div>
    <ol class="steps reveal-group">
      <?php $__currentLoopData = [
        ['Siswa', 'Siswa mengisi form', 'Kategori, lokasi, dan keterangan aspirasi.'],
        ['Admin', 'Admin memverifikasi', 'Memeriksa aspirasi dan menugaskan petugas.'],
        ['Petugas', 'Petugas menangani', 'Memperbaiki dan memperbarui progres.'],
        ['Admin', 'Admin menanggapi', 'Memberi umpan balik dan menetapkan status.'],
        ['Siswa', 'Siswa memantau', 'Melihat status, umpan balik, dan histori.'],
      ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <li class="reveal"><span><?php echo e($n + 1); ?></span><em class="who"><?php echo e($s[0]); ?></em><h3><?php echo e($s[1]); ?></h3><p><?php echo e($s[2]); ?></p></li>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ol>
  </div>
</section>


<section class="section section-white" id="kategori">
  <div class="wrap">
    <div class="section-head section-head-row reveal">
      <div><span class="eyebrow">06 Kategori</span><h2>Contoh kategori sarana</h2><p>Kategori dikelola oleh admin. Geser untuk melihat contohnya.</p></div>
      <div class="arrows">
        <button class="arrow kat-prev" type="button" aria-label="Sebelumnya"><svg class="i" style="transform:scaleX(-1)"><use href="#i-arrow"/></svg></button>
        <button class="arrow kat-next" type="button" aria-label="Berikutnya"><svg class="i"><use href="#i-arrow"/></svg></button>
      </div>
    </div>
    <div class="kategori swiper reveal">
      <div class="swiper-wrapper">
        <?php $__currentLoopData = [
            ['i-home', 'Ruang kelas', 'Meja, kursi, papan tulis, pintu, dan jendela.'],
            ['i-tool', 'Laboratorium', 'Komputer dan peralatan kegiatan praktik.'],
            ['i-bolt', 'Kelistrikan', 'Lampu, stopkontak, AC, kabel, dan jaringan.'],
            ['i-map', 'Sanitasi', 'Keran, saluran air, kloset, dan wastafel.'],
            ['i-file', 'Perpustakaan', 'Rak, meja baca, dan perangkat pendukung.'],
            ['i-shield', 'Area umum', 'Lapangan, gerbang, taman, dan parkir.'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="swiper-slide"><article class="kat"><span class="icon"><svg class="i"><use href="#<?php echo e($k[0]); ?>"/></svg></span><h3><?php echo e($k[1]); ?></h3><p><?php echo e($k[2]); ?></p></article></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
    <div class="kat-pagination"></div>
  </div>
</section>


<section class="section" id="daftar">
  <div class="wrap">
    <div class="section-head reveal">
      <span class="eyebrow">07 Daftar Aspirasi</span>
      <h2>Daftar aspirasi untuk admin</h2>
      <p>Admin dapat menyaring daftar per bulan, siswa, kategori, dan status. Coba filternya, lalu tekan Detail. Data hanya contoh.</p>
    </div>
    <div class="table-box reveal" data-list>
      <div class="filters">
        <input type="search" placeholder="Cari siswa, lokasi, atau petugas" aria-label="Cari" data-q>
        <select aria-label="Filter kategori" data-kat><option value="">Semua kategori</option><option>Kelistrikan</option><option>Sanitasi</option><option>Ruang kelas</option><option>Laboratorium</option><option>Area umum</option><option>Perpustakaan</option></select>
        <select aria-label="Filter bulan" data-bulan><option value="">Semua bulan</option><option>Desember 2026</option><option>November 2026</option></select>
        <select aria-label="Filter status" data-stat><option value="">Semua status</option><option>Baru</option><option>Diproses</option><option>Selesai</option></select>
      </div>
      <div class="table-scroll">
        <table>
          <thead><tr><th>Tanggal</th><th>Siswa</th><th>Kategori</th><th>Lokasi</th><th>Petugas</th><th>Status</th><th><span class="sr">Aksi</span></th></tr></thead>
          <tbody>
            <?php $__currentLoopData = [
              ['18 Des 2026','Desember 2026','Siswa A','Kelistrikan','Laboratorium komputer','AC tidak dingin sejak awal pekan.','Diproses','Petugas A','Perbaikan dijadwalkan oleh petugas.'],
              ['15 Des 2026','Desember 2026','Siswa B','Sanitasi','Toilet lantai 2','Keran wastafel bocor dan air menggenang.','Baru','Belum ditugaskan','Aspirasi diterima dan menunggu ditinjau admin.'],
              ['9 Des 2026','Desember 2026','Siswa C','Ruang kelas','XI RPL 1','Dua kursi patah di barisan belakang.','Selesai','Petugas B','Kursi sudah diganti. Terima kasih atas laporannya.'],
              ['28 Nov 2026','November 2026','Siswa D','Laboratorium','Lab jaringan','Beberapa kabel jaringan terlepas dari panel.','Selesai','Petugas A','Kabel sudah dirapikan dan diuji.'],
              ['21 Nov 2026','November 2026','Siswa E','Area umum','Gerbang sekolah','Engsel gerbang berkarat dan sulit dibuka.','Diproses','Petugas C','Petugas sedang menyiapkan perbaikan engsel.'],
              ['5 Nov 2026','November 2026','Siswa F','Perpustakaan','Rak buku','Rak bagian atas miring dan berisiko jatuh.','Baru','Belum ditugaskan','Aspirasi diterima dan menunggu ditinjau admin.'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr data-tgl="<?php echo e($r[0]); ?>" data-bulan="<?php echo e($r[1]); ?>" data-siswa="<?php echo e($r[2]); ?>" data-kat="<?php echo e($r[3]); ?>" data-lokasi="<?php echo e($r[4]); ?>" data-ket="<?php echo e($r[5]); ?>" data-status="<?php echo e($r[6]); ?>" data-petugas="<?php echo e($r[7]); ?>" data-fb="<?php echo e($r[8]); ?>">
              <td><?php echo e($r[0]); ?></td><td><?php echo e($r[2]); ?></td><td><?php echo e($r[3]); ?></td><td><?php echo e($r[4]); ?></td><td><?php echo e($r[7]); ?></td>
              <td><span class="badge" data-s="<?php echo e($r[6]); ?>"><?php echo e($r[6]); ?></span></td>
              <td><button class="link-btn" type="button" data-detail>Detail</button></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tbody>
        </table>
      </div>
      <p class="empty" hidden>Tidak ada aspirasi yang cocok dengan filter.</p>
    </div>
  </div>
</section>


<section class="section section-white" id="faq">
  <div class="wrap two-col two-col-top">
    <div class="reveal">
      <span class="eyebrow">08 FAQ</span>
      <h2>Pertanyaan umum</h2>
      <p class="lead">Jawaban singkat seputar penggunaan aplikasi untuk siswa, petugas, dan admin.</p>
      <a class="link" href="<?php echo e(route('login')); ?>">Masuk untuk mulai<svg class="i"><use href="#i-arrow"/></svg></a>
    </div>
    <div class="reveal">
      <input class="faq-search" type="search" placeholder="Cari pertanyaan" aria-label="Cari pertanyaan" data-faq-q>
      <div class="faq">
        <?php $__currentLoopData = [
          ['Apa itu aplikasi pengaduan sarana sekolah?', 'Aplikasi untuk menyampaikan pengaduan atau masukan tentang sarana dan prasarana sekolah, menanganinya, lalu memantau penyelesaiannya.'],
          ['Siapa saja penggunanya?', 'Ada tiga peran: siswa sebagai pengirim aspirasi, petugas sebagai pelaksana perbaikan, dan admin sebagai pengelola.'],
          ['Bagaimana siswa menyampaikan aspirasi?', 'Masuk dengan akun siswa, buka menu Buat Pengaduan, pilih kategori, isi lokasi dan keterangan, lalu kirim.'],
          ['Bagaimana siswa melihat perkembangannya?', 'Status penyelesaian, umpan balik, progres perbaikan, dan histori dapat dilihat pada akun siswa.'],
          ['Apa yang dilakukan petugas?', 'Petugas menerima tugas dari admin, membuka detail tugas, memperbarui progres penanganan, dan mencatat penyelesaian.'],
          ['Siapa yang menugaskan petugas?', 'Admin memverifikasi aspirasi yang masuk, lalu menugaskannya kepada petugas yang sesuai.'],
          ['Apa yang dilakukan admin?', 'Admin mengelola data master, memverifikasi dan menugaskan aspirasi, memberi umpan balik, mengubah status, serta menyusun laporan.'],
          ['Bagaimana admin mencari aspirasi tertentu?', 'Daftar aspirasi dapat disaring per tanggal, bulan, siswa, atau kategori.'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <details <?php if($n === 0): ?> open <?php endif; ?>><summary><?php echo e($f[0]); ?></summary><p><?php echo e($f[1]); ?></p></details>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
      <p class="empty faq-empty" hidden>Pertanyaan tidak ditemukan. Coba kata kunci lain.</p>
    </div>
  </div>
</section>


<section class="cta">
  <div class="wrap cta-inner reveal">
    <div><h2>Ada sarana sekolah yang perlu diperbaiki?</h2><p>Sampaikan aspirasi Anda sekarang agar dapat segera ditindaklanjuti.</p></div>
    <a class="btn btn-white" href="<?php echo e(route('login')); ?>">Masuk ke Aplikasi<svg class="i"><use href="#i-arrow"/></svg></a>
  </div>
</section>

</main>


<footer class="footer">
  <div class="wrap footer-grid">
    <div>
      <a class="brand" href="#beranda"><img src="<?php echo e(asset('images/smk-ti.png')); ?>" width="44" height="44" alt="" loading="lazy"><span><b>Pengaduan Sarana Sekolah</b><small>SMK TI Pembangunan Cimahi</small></span></a>
      <p>Aplikasi untuk menyampaikan aspirasi, menangani perbaikan, dan memantau penyelesaian pengaduan sarana sekolah.</p>
    </div>
    <div><h3>Halaman</h3><a href="#tentang">Tentang</a><a href="#demo">Demo</a><a href="#peran">Peran</a><a href="#akses">Hak Akses</a><a href="#alur">Alur</a><a href="#faq">FAQ</a></div>
    <div><h3>Layanan</h3><a href="<?php echo e(route('login')); ?>">Masuk</a><a href="<?php echo e(route('login')); ?>">Buat Aspirasi</a><a href="#daftar">Daftar Aspirasi</a></div>
    <div><h3>Institusi</h3><span>SMK TI Pembangunan Cimahi</span><span>Kota Cimahi, Jawa Barat</span></div>
  </div>
  <div class="wrap footer-bottom">
    <span>© <?php echo e(date('Y')); ?> Pengaduan Sarana Sekolah.</span>
    <span>Proyek Uji Kompetensi Keahlian Rekayasa Perangkat Lunak TP 2026/2027.</span>
  </div>
</footer>


<dialog class="modal" id="dlg-detail" aria-labelledby="dlg-title">
  <div class="modal-box">
    <button class="modal-x" type="button" data-close aria-label="Tutup">&times;</button>
    <p class="card-label">Detail aspirasi (contoh)</p>
    <div class="card-head"><h3 id="dlg-title" data-f="kat">Kategori</h3><span class="badge" data-f-badge data-s="Baru">Baru</span></div>
    <dl class="info">
      <div><dt>Tanggal</dt><dd data-f="tgl"></dd></div>
      <div><dt>Siswa</dt><dd data-f="siswa"></dd></div>
      <div><dt>Lokasi</dt><dd data-f="lokasi"></dd></div>
      <div><dt>Petugas</dt><dd data-f="petugas"></dd></div>
      <div><dt>Keterangan</dt><dd data-f="ket"></dd></div>
    </dl>
    <div class="feedback"><b>Umpan balik admin</b><p data-f="fb"></p></div>
  </div>
</dialog>
<dialog class="modal modal-foto" id="dlg-foto" aria-label="Foto diperbesar">
  <button class="modal-x" type="button" data-close aria-label="Tutup">&times;</button>
  <img alt="" hidden>
  <p class="foto-cap"></p>
</dialog>

<div class="toast" role="status" aria-live="polite"></div>
<button class="to-top" type="button" data-top aria-label="Kembali ke atas"><svg class="i"><use href="#i-arrow"/></svg></button>

<script src="<?php echo e(asset('vendor/swiper/swiper-bundle.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/beranda.js')); ?>"></script>
</body>
</html><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\landing.blade.php ENDPATH**/ ?>