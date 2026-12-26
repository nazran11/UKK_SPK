<?php
    $isHandling = request()->routeIs('petugas.pengaduan.*');
    $isResolution = request()->routeIs('petugas.penyelesaian.*');
?>
<div class="g t">UTAMA</div>
<a href="<?php echo e(route('petugas.dashboard')); ?>" data-tip="Dashboard" class="<?php echo e(request()->routeIs('petugas.dashboard') ? 'on' : ''); ?>" <?php if(request()->routeIs('petugas.dashboard')): ?> aria-current="page" <?php endif; ?>><svg class="i">
        <use href="#i-home" />
    </svg><span class="t">Dashboard</span></a>
<div class="g t">DATA SEKOLAH</div>
<a href="<?php echo e(route('petugas.data-siswa.index')); ?>" data-tip="Data Siswa" class="<?php echo e(request()->routeIs('petugas.data-siswa.*') ? 'on' : ''); ?>" <?php if(request()->routeIs('petugas.data-siswa.*')): ?> aria-current="page" <?php endif; ?>><svg class="i"><use href="#i-user" /></svg><span class="t">Data Siswa</span></a>
<div class="g t">PENGADUAN</div>
<a href="<?php echo e(route('petugas.pengaduan.daftar')); ?>" data-tip="Tugas Saya" class="<?php echo e($isHandling ? 'on' : ''); ?>" <?php if($isHandling): ?> aria-current="page" <?php endif; ?>><svg class="i">
        <use href="#i-tool" />
    </svg><span class="t">Tugas Saya</span></a>
<a href="<?php echo e(route('petugas.reports.index')); ?>" data-tip="Laporan" class="<?php echo e(request()->routeIs('petugas.reports.*') ? 'on' : ''); ?>" <?php if(request()->routeIs('petugas.reports.*')): ?> aria-current="page" <?php endif; ?>><svg class="i"><use href="#i-db" /></svg><span class="t">Laporan</span></a>
<a href="<?php echo e(route('petugas.penyelesaian.index')); ?>" data-tip="Penyelesaian" class="<?php echo e($isResolution ? 'on' : ''); ?>" <?php if($isResolution): ?> aria-current="page" <?php endif; ?>><svg class="i">
        <use href="#i-check" />
    </svg><span class="t">Penyelesaian</span></a>
<div class="g t">KOMUNIKASI</div>
<a href="<?php echo e(route('chat.index')); ?>" data-tip="Percakapan" class="<?php echo e(request()->routeIs('chat.*') ? 'on' : ''); ?>" <?php if(request()->routeIs('chat.*')): ?> aria-current="page" <?php endif; ?>><svg class="i">
        <use href="#i-chat" />
    </svg><span class="t">Percakapan</span></a>
<div class="g t">AKUN</div>
<a href="<?php echo e(route('profil.edit')); ?>" data-tip="Profil" class="<?php echo e(request()->routeIs('profil.*') ? 'on' : ''); ?>" <?php if(request()->routeIs('profil.*')): ?> aria-current="page" <?php endif; ?>><svg class="i"><use href="#i-user" /></svg><span class="t">Profil</span></a>
<form method="POST" action="<?php echo e(route('logout')); ?>">
    <?php echo csrf_field(); ?>
    <button type="submit" data-tip="Logout" class="lo"><svg class="i"><use href="#i-out" /></svg><span class="t">Logout</span></button>
</form><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views/partials/sidebar-petugas.blade.php ENDPATH**/ ?>