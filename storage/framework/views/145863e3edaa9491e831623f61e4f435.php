
<?php $__env->startSection('title','Penyelesaian'); ?>
<?php $__env->startSection('role', Auth::user()->role); ?>
<?php $__env->startSection('role_label', Auth::user()->role === 'petugas' ? 'Petugas' : 'Admin'); ?>
<?php $__env->startSection('crumb','Transaksi / Penyelesaian'); ?>
<?php $__env->startSection('name', Auth::user()->nama ?: Auth::user()->username); ?>
<?php $__env->startSection('initial', strtoupper(substr(Auth::user()->username, 0, 1))); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/utama.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/pengaduan.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="master-page">
  <div class="ph"><div><h1>Penyelesaian pengaduan</h1><p>Selesaikan laporan dengan dokumentasi dan catatan hasil.</p></div></div>
  <div class="card master-data-card">
    <div class="tw">
      <table>
        <thead><tr><th>Nomor</th><th>Lokasi</th><th>Petugas</th><th>Progres</th><th>Status</th><th style="width:130px"></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <?php
            $aspirasi = $report->aspirasi;
            $canComplete = Auth::user()->role === 'admin' || (int) $aspirasi->idpetugas === (int) (Auth::user()->petugas->idpetugas ?? 0);
          ?>
          <tr>
            <td><b><?php echo e($report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan); ?></b></td>
            <td><?php echo e($report->Lokasi); ?></td>
            <td><?php echo e($aspirasi->petugas->nama ?? '-'); ?></td>
            <td><div class="progress-track"><i style="width:<?php echo e($aspirasi->progress ?? 0); ?>%"></i></div><small><?php echo e($aspirasi->progress ?? 0); ?>%</small></td>
            <td><span class="badge <?php echo e($aspirasi->status === 'selesai' ? 'o' : 'w'); ?>"><?php echo e(str_replace('_',' ',ucfirst($aspirasi->status))); ?></span></td>
            <td>
              <?php if($aspirasi->status !== 'selesai' && $canComplete): ?>
                <button class="master-icon-btn master-edit" type="button" data-open="c-<?php echo e($report->idPelaporan); ?>" title="Selesaikan"><svg class="i"><use href="#i-check"/></svg></button>
              <?php else: ?>
                <a class="master-icon-btn master-view" href="<?php echo e(Auth::user()->role === 'admin' ? route('admin.pengaduan.show', $report) : route('petugas.pengaduan.show', $report)); ?>" title="Detail"><svg class="i"><use href="#i-eye"/></svg></a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="6"><div class="empty"><b>Tidak ada data penyelesaian</b>Pengaduan siap selesai akan muncul di sini.</div></td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
    <?php if($reports->hasPages()): ?><div class="master-pagination"><?php echo e($reports->links()); ?></div><?php endif; ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('modals'); ?>
<?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <?php
    $aspirasi = $report->aspirasi;
    $canComplete = Auth::user()->role === 'admin' || (int) $aspirasi->idpetugas === (int) (Auth::user()->petugas->idpetugas ?? 0);
  ?>
  <?php if($aspirasi->status !== 'selesai' && $canComplete): ?>
  <div class="ov" id="c-<?php echo e($report->idPelaporan); ?>">
    <div class="md">
      <h3>Selesaikan pengaduan?</h3>
      <p>Pastikan perbaikan selesai dan dokumentasi sudah tersedia.</p>
      <form method="POST" enctype="multipart/form-data" action="<?php echo e(Auth::user()->role === 'petugas' ? route('petugas.penyelesaian.complete', $report) : route('admin.transaksi.complete', $report)); ?>">
        <?php echo csrf_field(); ?>
        <div class="field"><label>Catatan penyelesaian</label><textarea class="in" name="resolution_note" rows="3" required></textarea></div>
        <div class="field"><label>Foto sesudah</label><input class="in" type="file" name="foto_sesudah[]" accept=".jpg,.jpeg,.png,.webp" data-image-preview multiple required><small>Pilih hingga 5 foto JPG, PNG, atau WEBP; maksimal 4 MB per foto.</small><div class="image-upload-preview" data-image-preview-container hidden></div></div>
        <div class="ac"><button type="button" class="btn out" data-close>Batal</button><button class="btn" type="submit">Konfirmasi selesai</button></div>
      </form>
    </div>
  </div>
  <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopPush(); ?>
<?php $__env->startPush('scripts'); ?><script src="<?php echo e(asset('js/pratinjau-gambar.js')); ?>" defer></script><?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\transaksi\penyelesaian.blade.php ENDPATH**/ ?>