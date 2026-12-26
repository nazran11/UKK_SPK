
<?php $__env->startSection('title','Penugasan Pengaduan'); ?>
<?php $__env->startSection('role','admin'); ?>
<?php $__env->startSection('role_label','Admin'); ?>
<?php $__env->startSection('crumb','Transaksi / Penugasan'); ?>
<?php $__env->startSection('name','Admin Sekolah'); ?>
<?php $__env->startSection('initial','A'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/utama.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/pengaduan.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="master-page">
  <div class="ph"><div><h1>Penugasan pengaduan</h1><p>Tetapkan petugas untuk pengaduan yang sudah diterima.</p></div></div>
  <div class="card master-data-card">
    <div class="tw"><table>
      <thead><tr><th>Nomor</th><th>Pengaduan</th><th>Lokasi</th><th>Status</th><th>Petugas saat ini</th><th style="width:70px"></th></tr></thead>
      <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php $aspirasi = $report->aspirasi; ?>
        <tr>
          <td><b><?php echo e($report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan); ?></b></td>
          <td><?php echo e($report->judul ?: $report->Ket); ?></td>
          <td><?php echo e($report->Lokasi); ?></td>
          <td><span class="badge w"><?php echo e(str_replace('_',' ',ucfirst($aspirasi->status))); ?></span></td>
          <td><?php echo e($aspirasi->petugas->nama ?? '-'); ?></td>
          <td><button class="master-icon-btn master-edit" type="button" data-open="a-<?php echo e($report->idPelaporan); ?>" title="Tugaskan"><svg class="i"><use href="#i-edit"/></svg></button></td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6"><div class="empty"><b>Tidak ada pengaduan untuk ditugaskan</b>Pengaduan akan muncul setelah diverifikasi.</div></td></tr>
      <?php endif; ?>
      </tbody>
    </table></div>
    <?php if($reports->hasPages()): ?><div class="master-pagination"><?php echo e($reports->links()); ?></div><?php endif; ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('modals'); ?>
<?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <div class="ov" id="a-<?php echo e($report->idPelaporan); ?>">
    <div class="md">
      <h3>Tetapkan petugas</h3>
      <p><?php echo e($report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan); ?></p>
      <form method="POST" action="<?php echo e(route('admin.transaksi.assign', $report)); ?>">
        <?php echo csrf_field(); ?>
        <div class="field"><label>Petugas</label><select class="in" name="idpetugas" required><option value="">Pilih petugas</option><?php $__currentLoopData = $petugas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($staff->idpetugas); ?>" <?php if($report->aspirasi->idpetugas == $staff->idpetugas): echo 'selected'; endif; ?>><?php echo e($staff->nama); ?> · <?php echo e($staff->hak ?: 'Petugas'); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="field"><label>Catatan penugasan</label><textarea class="in" name="catatan" rows="3"><?php echo e($report->aspirasi->feedback); ?></textarea></div>
        <div class="ac"><button type="button" class="btn out" data-close>Batal</button><button class="btn" type="submit">Simpan penugasan</button></div>
      </form>
    </div>
  </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\transaksi\penugasan.blade.php ENDPATH**/ ?>