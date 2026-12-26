
<?php $__env->startSection('title','Audit Log Activity'); ?>
<?php $__env->startSection('role','admin'); ?>
<?php $__env->startSection('role_label','Admin'); ?>
<?php $__env->startSection('crumb','Audit Log Activity'); ?>
<?php $__env->startSection('initial', substr(Auth::user()->nama ?? Auth::user()->username, 0, 1)); ?>
<?php $__env->startSection('name', Auth::user()->nama ?? Auth::user()->username); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/utama.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/dataTables.bootstrap5.min.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/report-datatables.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="master-page audit-page">
  <div class="ph"><div><h1>Audit Log Activity</h1><p>Riwayat penggunaan aplikasi seluruh role.</p></div></div>

  <form class="card master-filter-form audit-filter-form" method="GET" action="<?php echo e(route('admin.audit.index')); ?>">
    <div class="search-field"><input class="in" type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama, email, aktivitas, atau URL" aria-label="Cari aktivitas"></div>
    <select class="in" name="role" aria-label="Filter role"><option value="">Semua role</option><?php $__currentLoopData = ['admin'=>'Admin','petugas'=>'Petugas','siswa'=>'Siswa']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if(request('role')==$value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
    <select class="in" name="jenis" aria-label="Jenis aktivitas"><option value="">Semua jenis</option><?php $__currentLoopData = ['login'=>'Login','logout'=>'Logout','create'=>'Penambahan','update'=>'Perubahan','delete'=>'Penghapusan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if(request('jenis')==$value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
    <input class="in" type="date" name="tanggal" value="<?php echo e(request('tanggal')); ?>" aria-label="Filter tanggal">
    <a class="btn out" href="<?php echo e(route('admin.audit.index')); ?>">Reset</a>
  </form>
  <p class="master-filter-summary">Menampilkan <?php echo e($logs->count()); ?> dari <?php echo e($logs->total()); ?> aktivitas</p>

  <div class="card master-data-card audit-table-card">
    <div class="tw"><table class="audit-table"><thead><tr><th>No.</th><th>Pengguna</th><th>Email</th><th>Role</th><th>Aktivitas</th><th>URL</th><th>Method</th><th>IP Address</th><th>Waktu</th><th></th></tr></thead><tbody>
      <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index=>$log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
          $subject=strtolower($log->subject);
          $badge='neutral';
          if(str_contains($subject,'login gagal')) $badge='danger';
          elseif(str_contains($subject,'login')) $badge='success';
          elseif(str_contains($subject,'logout')) $badge='warning';
          elseif(str_contains($subject,'menambah')||str_contains($subject,'membuat')) $badge='success';
          elseif(str_contains($subject,'memperbarui')||str_contains($subject,'diperbarui')||str_contains($subject,'progres')) $badge='info';
          elseif(str_contains($subject,'menghapus')||str_contains($subject,'dihapus')) $badge='danger';
        ?>
        <tr><td><?php echo e($logs->firstItem()+$index); ?></td><td><b><?php echo e($log->user->nama ?? $log->user->username ?? 'Guest'); ?></b></td><td><?php echo e($log->user->email ?? '-'); ?></td><td><?php echo e($log->user ? ucfirst($log->user->role) : 'Guest'); ?></td><td><span class="audit-badge <?php echo e($badge); ?>"><?php echo e($log->subject); ?></span></td><td class="audit-url"><?php echo e($log->url); ?></td><td><span class="method-badge"><?php echo e($log->method); ?></span></td><td><?php echo e($log->ip_address ?: '-'); ?></td><td><?php echo e($log->created_at?->format('d/m/Y H:i:s')); ?></td><td><button type="button" class="master-icon-btn master-view" data-open="audit-<?php echo e($log->id); ?>" title="Lihat detail" aria-label="Lihat detail"><svg class="i"><use href="#i-eye"/></svg></button></td></tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="10" class="audit-empty">Belum ada aktivitas yang tercatat.</td></tr>
      <?php endif; ?>
    </tbody></table></div>
    <div class="master-pagination"><?php echo e($logs->links('vendor.pagination.audit')); ?></div>
  </div>
</div>
<?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="ov" id="audit-<?php echo e($log->id); ?>" role="dialog"><div class="md audit-detail-modal"><h3>Detail Aktivitas</h3><dl><dt>Pengguna</dt><dd><?php echo e($log->user->nama ?? $log->user->username ?? 'Guest'); ?></dd><dt>Email</dt><dd><?php echo e($log->user->email ?? '-'); ?></dd><dt>Role</dt><dd><?php echo e($log->user ? ucfirst($log->user->role) : 'Guest'); ?></dd><dt>Aktivitas</dt><dd><?php echo e($log->subject); ?></dd><dt>URL</dt><dd><?php echo e($log->url); ?></dd><dt>Method</dt><dd><?php echo e($log->method); ?></dd><dt>IP Address</dt><dd><?php echo e($log->ip_address ?: '-'); ?></dd><dt>Browser/User Agent</dt><dd><?php echo e($log->agent ?: '-'); ?></dd><dt>Waktu</dt><dd><?php echo e($log->created_at?->format('d/m/Y H:i:s')); ?></dd></dl><div class="ac"><button type="button" class="btn out" data-close>Tutup</button></div></div></div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\admin\audit\index.blade.php ENDPATH**/ ?>