<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
  <meta http-equiv="Pragma" content="no-cache">
  <title><?php echo $__env->yieldContent('title'); ?> | Pengaduan Sarana</title>
  <link rel="icon" href="<?php echo e(asset('images/smk-ti.png')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/bootstrap.min.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/aplikasi.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/autentikasi.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/bootstrap-aplikasi.css')); ?>">
</head>

<body class="auth-layout">
  <?php echo $__env->make('partials.icons', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <div class="auth">
    <section class="box">
      <a class="back" href="<?php echo e(route('home')); ?>"><svg class="i back-icon">
          <use href="#i-arrow" />
        </svg>Kembali ke beranda</a>
      <form <?php echo $__env->yieldContent('form_tag', 'data-demo novalidate'); ?> id="main">
        <?php echo csrf_field(); ?>
        <a class="brand auth-school-brand" href="<?php echo e(route('home')); ?>"><img src="<?php echo e(asset('images/smk-ti.png')); ?>"
            alt="Logo SMK TI Pembangunan Cimahi"><span>Pengaduan Sarana<small>SMK TI Pembangunan
              Cimahi</small></span></a>
        <?php echo $__env->yieldContent('form'); ?>
        <p class="help">Butuh bantuan akun? Hubungi admin sekolah.</p>
      </form>
    </section>
    <section class="art">
      <div class="art-in">
        <span class="pill">Layanan resmi sekolah</span>
        <h2>Fasilitas sekolah yang rusak, ditangani dengan jelas.</h2>
        <ul class="pts">
          <li><svg class="i">
              <use href="#i-check" />
            </svg>Laporan tercatat dan terverifikasi</li>
          <li><svg class="i">
              <use href="#i-check" />
            </svg>Petugas ditugaskan dan terpantau</li>
          <li><svg class="i">
              <use href="#i-check" />
            </svg>Status dapat dilihat kapan saja</li>
        </ul>
        <div class="stage">
          <div class="tl-card">
            <div class="ch">
              <h3>Keran bocor, Toilet lantai 2</h3><span class="badge w">Diproses</span>
            </div>
            <ul class="tl">
              <li class="d"><b>Laporan diterima</b><small>Senin, 08.12</small></li>
              <li class="d"><b>Diverifikasi admin</b><small>Senin, 09.40</small></li>
              <li class="n"><b>Sedang diperbaiki</b><small>Petugas: Pak Dedi</small></li>
              <li><b>Selesai</b></li>
            </ul>
          </div>
          <div class="fc f1"><svg class="i">
              <use href="#i-check" />
            </svg>
            <div><b>Status jelas</b><small>Setiap tahap tercatat</small></div>
          </div>
        </div>
      </div>
    </section>
  </div>
  <div id="toasts" aria-live="polite">
    <?php if(session('logout_success')): ?>
      <div class="toast toast-success" role="status" data-auto-toast>
        <div class="toast-copy"><strong>Logout Berhasil</strong><span><?php echo e(session('logout_success')); ?></span></div>
        <button type="button" class="toast-close" aria-label="Tutup notifikasi">&times;</button>
      </div>
    <?php endif; ?>
  </div>
  <script src="<?php echo e(asset('js/bootstrap.bundle.min.js')); ?>"></script>
  <script src="<?php echo e(asset('js/aplikasi.js')); ?>"></script>
</body>

</html><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\layouts\auth.blade.php ENDPATH**/ ?>