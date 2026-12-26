<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title><?php echo $__env->yieldContent('title'); ?> | Pengaduan Sarana SMK TI Pembangunan Cimahi</title>
  <link rel="stylesheet" href="<?php echo e(asset('css/bootstrap.min.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/aplikasi.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/pengelolaan-gambar.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/bootstrap-aplikasi.css')); ?>">
  <link rel="icon" href="<?php echo e(asset('images/smk-ti.png')); ?>">

  <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body class="app-layout" <?php if(session('modal')): ?> data-validation-modal="<?php echo e(session('modal')); ?>" <?php endif; ?>>
  <?php echo $__env->make('partials.icons', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <div class="app">
    <aside class="side" id="side">
      <a class="brand app-school-brand" href="<?php echo e(route('home')); ?>"><img src="<?php echo e(asset('images/smk-ti.png')); ?>"
          alt="Logo SMK TI Pembangunan Cimahi"><span class="t">Sarana Pengaduan<small>SMK TI Pembangunan
            Cimahi</small></span></a>
      <?php echo $__env->make('partials.sidebar-' . $__env->yieldContent('role'), array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </aside>
    <div class="scrim" data-collapse></div>
    <div class="content">
      <header class="top">
        <div class="l">
          <button class="ib" data-collapse aria-label="Buka atau tutup menu" aria-controls="side"><svg class="i">
              <use href="#i-menu" />
            </svg></button>
          <span class="bc"><?php echo $__env->yieldContent('role_label'); ?> / <b><?php echo $__env->yieldContent('crumb'); ?></b></span>
        </div>
        <div class="r">
          <div class="clock" aria-live="off"><b data-time>00:00:00</b><small data-date>Memuat tanggal</small></div>
          <div class="dd"><button class="who" data-dd><span class="av"><?php if(Auth::user()->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists(Auth::user()->avatar)): ?><img src="<?php echo e(route('lampiran.show', ['path' => Auth::user()->avatar])); ?>" alt="" data-image-fallback><span class="avatar-fallback" hidden><?php echo $__env->yieldContent('initial', 'A'); ?></span><?php else: ?> <?php echo $__env->yieldContent('initial', 'A'); ?> <?php endif; ?></span>
              <div><?php echo $__env->yieldContent('name', 'Pengguna'); ?><small><?php echo $__env->yieldContent('role_label'); ?></small></div>
            </button>
            <div class="mn"><a href="<?php echo e(route('profil.edit')); ?>">Profil saya</a><form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="rd">Keluar</button>
              </form>
            </div>
          </div>
        </div>
      </header>
      <main class="main pg" id="main"><?php echo $__env->yieldContent('content'); ?></main>
    </div>
  </div>
  <div class="modal fade logout-modal" id="logout-confirm-modal" tabindex="-1" aria-labelledby="logout-confirm-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title" id="logout-confirm-title">Konfirmasi Logout</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
        <form id="logout-confirm-form" method="POST">
          <?php echo csrf_field(); ?>
          <div class="modal-body"><div class="logout-modal-icon mb-2"><svg class="i"><use href="#i-out" /></svg></div><p class="mb-0">Apakah Anda yakin ingin keluar dari akun sekarang?</p></div>
          <div class="modal-footer"><button type="button" class="btn btn-secondary out" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-danger danger">Ya, Logout</button></div>
        </form>
      </div>
    </div>
  </div>

  <div id="toasts" aria-live="polite">
    <?php if(session('login_success')): ?>
      <div class="toast toast-success" role="status" data-auto-toast>
        <div class="toast-copy"><strong>Login Berhasil</strong><span><?php echo e(session('login_success')); ?></span></div>
        <button type="button" class="toast-close" aria-label="Tutup notifikasi">&times;</button>
      </div>
    <?php endif; ?>
    <?php if(session('success')): ?>
      <div class="toast toast-success" role="status" data-auto-toast>
        <div class="toast-copy"><strong>Berhasil</strong><span><?php echo e(session('success')); ?></span></div>
        <button type="button" class="toast-close" aria-label="Tutup notifikasi">&times;</button>
      </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
      <div class="toast toast-error" role="alert" data-auto-toast>
        <div class="toast-copy"><strong>Gagal</strong><span><?php echo e(session('error')); ?></span></div>
        <button type="button" class="toast-close" aria-label="Tutup notifikasi">&times;</button>
      </div>
    <?php endif; ?>
    <?php if(session('warning')): ?>
      <div class="toast toast-warning" role="status" data-auto-toast>
        <div class="toast-copy"><strong>Perhatian</strong><span><?php echo e(session('warning')); ?></span></div>
        <button type="button" class="toast-close" aria-label="Tutup notifikasi">&times;</button>
      </div>
    <?php endif; ?>
  </div>
  <?php echo $__env->yieldPushContent('modals'); ?>
  <script src="<?php echo e(asset('js/bootstrap.bundle.min.js')); ?>"></script>
  <script src="<?php echo e(asset('js/aplikasi.js')); ?>"></script>
  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\layouts\app.blade.php ENDPATH**/ ?>