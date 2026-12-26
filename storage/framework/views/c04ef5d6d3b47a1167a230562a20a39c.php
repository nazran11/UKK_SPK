<div class="g t">UTAMA</div>
<a href="<?php echo e(route('siswa.dashboard')); ?>" data-tip="Dashboard"
    class="<?php echo e(request()->routeIs('siswa.dashboard') ? 'on' : ''); ?>" <?php if(request()->routeIs('siswa.dashboard')): ?> aria-current="page" <?php endif; ?>><svg class="i">
        <use href="#i-home" />
    </svg><span class="t">Dashboard</span></a>
<div class="g t">PENGADUAN</div>
<a href="<?php echo e(route('siswa.buat-pengaduan')); ?>" data-tip="Buat Pengaduan"
    class="<?php echo e(request()->routeIs('siswa.buat-pengaduan') ? 'on' : ''); ?>" <?php if(request()->routeIs('siswa.buat-pengaduan')): ?> aria-current="page" <?php endif; ?>><svg class="i">
        <use href="#i-plus" />
    </svg><span class="t">Buat Pengaduan</span></a>
<a href="<?php echo e(route('siswa.pengaduan.daftar')); ?>" data-tip="Pengaduan Saya" class="<?php echo e(request()->routeIs('siswa.pengaduan.daftar') || request()->routeIs('siswa.pengaduan.show') ? 'on' : ''); ?>" <?php if(request()->routeIs('siswa.pengaduan.daftar') || request()->routeIs('siswa.pengaduan.show')): ?> aria-current="page" <?php endif; ?>><svg class="i">
        <use href="#i-clip" />
    </svg><span class="t">Pengaduan Saya</span></a>
<a href="<?php echo e(route('siswa.pengaduan.riwayat')); ?>" data-tip="Riwayat" class="<?php echo e(request()->routeIs('siswa.pengaduan.riwayat') ? 'on' : ''); ?>" <?php if(request()->routeIs('siswa.pengaduan.riwayat')): ?> aria-current="page" <?php endif; ?>><svg class="i">
        <use href="#i-chat" />
    </svg><span class="t">Riwayat Pengaduan</span></a>
<div class="g t">KOMUNIKASI</div>
<a href="<?php echo e(route('chat.index')); ?>" data-tip="Chat" class="<?php echo e(request()->routeIs('chat.*') ? 'on' : ''); ?>" <?php if(request()->routeIs('chat.*')): ?> aria-current="page" <?php endif; ?>><svg class="i">
        <use href="#i-clock" />
    </svg><span class="t">Chat</span></a>
<div class="g t">AKUN</div>
<a href="<?php echo e(route('profil.edit')); ?>" data-tip="Profil" class="<?php echo e(request()->routeIs('profil.*') ? 'on' : ''); ?>" <?php if(request()->routeIs('profil.*')): ?> aria-current="page" <?php endif; ?>><svg class="i"><use href="#i-user" /></svg><span class="t">Profil</span></a>
<form method="POST" action="<?php echo e(route('logout')); ?>">
    <?php echo csrf_field(); ?>
    <button type="submit" data-tip="Logout" class="lo"><svg class="i"><use href="#i-out" /></svg><span class="t">Logout</span></button>
</form><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\partials\sidebar-siswa.blade.php ENDPATH**/ ?>