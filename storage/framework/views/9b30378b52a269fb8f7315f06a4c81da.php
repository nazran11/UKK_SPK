<?php
    $isDataMaster = request()->routeIs('admin.data-pengguna.*') || request()->routeIs('admin.data-siswa.*') || request()->routeIs('admin.data-petugas.*') || request()->routeIs('admin.kategori-sarana.*') || request()->routeIs('admin.lokasi.*') || request()->routeIs('admin.sarana.*');
    $isComplaints = request()->routeIs('admin.pengaduan.*');
    $isTransactions = request()->routeIs('admin.transaksi.*');
    $isReports = request()->routeIs('admin.reports.*') || request()->routeIs('admin.audit.*');
?>
<div class="g t">UTAMA</div>
<a href="<?php echo e(route('admin.dashboard')); ?>" data-tip="Dashboard"
    class="<?php echo e(request()->routeIs('admin.dashboard') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.dashboard')): ?> aria-current="page" <?php endif; ?>><svg class="i">
        <use href="#i-home" />
    </svg><span class="t">Dashboard</span></a>
<div class="g t">KELOLA</div>
<details <?php echo e($isDataMaster ? 'open' : ''); ?> class="<?php echo e($isDataMaster ? 'parent-active' : ''); ?>">
    <summary data-tip="Data Master"><svg class="i">
            <use href="#i-db" />
        </svg><span class="t">Data Master</span></summary>
    <div class="sub">
        <a href="<?php echo e(route('admin.data-pengguna.index')); ?>" class="<?php echo e(request()->routeIs('admin.data-pengguna.*') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.data-pengguna.*')): ?> aria-current="page" <?php endif; ?>><span class="t">Data Pengguna</span></a>
        <a href="<?php echo e(route('admin.data-siswa.index')); ?>" class="<?php echo e(request()->routeIs('admin.data-siswa.*') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.data-siswa.*')): ?> aria-current="page" <?php endif; ?>><span class="t">Data Siswa</span></a>
        <a href="<?php echo e(route('admin.data-petugas.index')); ?>" class="<?php echo e(request()->routeIs('admin.data-petugas.*') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.data-petugas.*')): ?> aria-current="page" <?php endif; ?>><span class="t">Data Petugas</span></a>
        <a href="<?php echo e(route('admin.kategori-sarana.index')); ?>" class="<?php echo e(request()->routeIs('admin.kategori-sarana.*') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.kategori-sarana.*')): ?> aria-current="page" <?php endif; ?>><span class="t">Kategori Sarana</span></a>
        <a href="<?php echo e(route('admin.lokasi.index')); ?>" class="<?php echo e(request()->routeIs('admin.lokasi.*') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.lokasi.*')): ?> aria-current="page" <?php endif; ?>><span class="t">Lokasi</span></a>
        <a href="<?php echo e(route('admin.sarana.index')); ?>" class="<?php echo e(request()->routeIs('admin.sarana.*') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.sarana.*')): ?> aria-current="page" <?php endif; ?>><span class="t">Data Sarana</span></a>
    </div>
</details>
<details <?php echo e($isComplaints ? 'open' : ''); ?> class="<?php echo e($isComplaints ? 'parent-active' : ''); ?>">
    <summary data-tip="Pengaduan"><svg class="i">
            <use href="#i-clip" />
        </svg><span class="t">Pengaduan</span></summary>
    <div class="sub">
        <a href="<?php echo e(route('admin.pengaduan.daftar')); ?>" class="<?php echo e(request()->routeIs('admin.pengaduan.daftar') || request()->routeIs('admin.pengaduan.show') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.pengaduan.daftar') || request()->routeIs('admin.pengaduan.show')): ?> aria-current="page" <?php endif; ?>><span
                class="t">Semua Pengaduan</span></a><a href="<?php echo e(route('admin.pengaduan.masuk')); ?>" class="<?php echo e(request()->routeIs('admin.pengaduan.masuk') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.pengaduan.masuk')): ?> aria-current="page" <?php endif; ?>><span class="t">Pengaduan Masuk</span></a><a
            href="<?php echo e(route('admin.pengaduan.diproses')); ?>" class="<?php echo e(request()->routeIs('admin.pengaduan.diproses') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.pengaduan.diproses')): ?> aria-current="page" <?php endif; ?>><span class="t">Pengaduan Diproses</span></a><a href="<?php echo e(route('admin.pengaduan.selesai')); ?>" class="<?php echo e(request()->routeIs('admin.pengaduan.selesai') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.pengaduan.selesai')): ?> aria-current="page" <?php endif; ?>><span class="t">Pengaduan Selesai</span></a><a href="<?php echo e(route('admin.pengaduan.riwayat')); ?>" class="<?php echo e(request()->routeIs('admin.pengaduan.riwayat') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.pengaduan.riwayat')): ?> aria-current="page" <?php endif; ?>><span class="t">Riwayat</span></a>
    </div>
</details>
<details <?php echo e($isTransactions ? 'open' : ''); ?> class="<?php echo e($isTransactions ? 'parent-active' : ''); ?>">
    <summary data-tip="Transaksi"><svg class="i">
            <use href="#i-swap" />
        </svg><span class="t">Transaksi</span></summary>
    <div class="sub"><a href="<?php echo e(route('admin.transaksi.verify')); ?>" class="<?php echo e(request()->routeIs('admin.transaksi.verify') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.transaksi.verify')): ?> aria-current="page" <?php endif; ?>><span class="t">Verifikasi</span></a><a href="<?php echo e(route('admin.transaksi.assignment')); ?>" class="<?php echo e(request()->routeIs('admin.transaksi.assignment') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.transaksi.assignment')): ?> aria-current="page" <?php endif; ?>><span class="t">Penugasan</span></a><a
            href="<?php echo e(route('admin.transaksi.handling')); ?>" class="<?php echo e(request()->routeIs('admin.transaksi.handling') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.transaksi.handling')): ?> aria-current="page" <?php endif; ?>><span class="t">Penanganan</span></a><a href="<?php echo e(route('admin.transaksi.resolution')); ?>" class="<?php echo e(request()->routeIs('admin.transaksi.resolution') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.transaksi.resolution')): ?> aria-current="page" <?php endif; ?>><span class="t">Penyelesaian</span></a></div>
</details>
<div class="g t">LAPORAN</div>
<details <?php echo e($isReports ? 'open' : ''); ?> class="<?php echo e($isReports ? 'parent-active' : ''); ?>">
    <summary data-tip="Laporan"><svg class="i"><use href="#i-chart" /></svg><span class="t">Laporan</span></summary>
    <div class="sub">
        <a href="<?php echo e(route('admin.reports.index')); ?>" class="<?php echo e(request()->routeIs('admin.reports.index') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.reports.index')): ?> aria-current="page" <?php endif; ?>><span class="t">Laporan Data Pengaduan</span></a>
        <a href="<?php echo e(route('admin.reports.handling')); ?>" class="<?php echo e(request()->routeIs('admin.reports.handling') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.reports.handling')): ?> aria-current="page" <?php endif; ?>><span class="t">Laporan Penanganan Pengaduan</span></a>
        <a href="<?php echo e(route('admin.reports.performance')); ?>" class="<?php echo e(request()->routeIs('admin.reports.performance') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.reports.performance')): ?> aria-current="page" <?php endif; ?>><span class="t">Laporan Kinerja Petugas</span></a>
        <a href="<?php echo e(route('admin.reports.damage')); ?>" class="<?php echo e(request()->routeIs('admin.reports.damage') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.reports.damage')): ?> aria-current="page" <?php endif; ?>><span class="t">Laporan Kerusakan Sarana</span></a>
        <a href="<?php echo e(route('admin.audit.index')); ?>" class="<?php echo e(request()->routeIs('admin.audit.*') ? 'on' : ''); ?>" <?php if(request()->routeIs('admin.audit.*')): ?> aria-current="page" <?php endif; ?>><span class="t">Laporan Aktivitas Sistem</span></a>
    </div>
</details>

<div class="g t">KOMUNIKASI</div>
<a href="<?php echo e(route('chat.index')); ?>" data-tip="Percakapan" class="<?php echo e(request()->routeIs('chat.*') ? 'on' : ''); ?>" <?php if(request()->routeIs('chat.*')): ?> aria-current="page" <?php endif; ?>><svg class="i"><use href="#i-chat" /></svg><span class="t">Percakapan</span></a>
<div class="g t">AKUN</div>
<a href="<?php echo e(route('profil.edit')); ?>" data-tip="Profil" class="<?php echo e(request()->routeIs('profil.*') ? 'on' : ''); ?>" <?php if(request()->routeIs('profil.*')): ?> aria-current="page" <?php endif; ?>><svg class="i"><use href="#i-user" /></svg><span class="t">Profil</span></a>
<form method="POST" action="<?php echo e(route('logout')); ?>">
    <?php echo csrf_field(); ?>
    <button type="submit" data-tip="Logout" class="lo"><svg class="i"><use href="#i-out" /></svg><span class="t">Logout</span></button>
</form><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views/partials/sidebar-admin.blade.php ENDPATH**/ ?>