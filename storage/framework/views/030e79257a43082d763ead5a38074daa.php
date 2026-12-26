<?php $__env->startPush('styles'); ?><link rel="stylesheet" href="<?php echo e(asset('css/halaman-peran.css')); ?>"><?php $__env->stopPush(); ?>
<?php $__env->startSection('title','Dashboard Siswa'); ?><?php $__env->startSection('role','siswa'); ?><?php $__env->startSection('role_label','Siswa'); ?><?php $__env->startSection('crumb','Dashboard'); ?><?php $__env->startSection('name', $siswa->nama ?? 'Siswa'); ?><?php $__env->startSection('initial', strtoupper(substr($siswa->nama ?? 'S', 0, 1))); ?>
<?php $__env->startSection('content'); ?>
<div class="ph"><div><h1>Halo, <?php echo e($siswa->nama ?? 'Siswa'); ?></h1><p>Pantau laporan yang Anda buat.</p></div><a class="btn" href="<?php echo e(route('siswa.buat-pengaduan')); ?>">Buat pengaduan</a></div>
<div class="board">
  <div class="kpi">
    <div class="card k"><span>Total pengaduan</span><b data-count="<?php echo e($counts['total']); ?>">0</b><em>Riwayat akun Anda</em></div>
    <div class="card k"><span>Menunggu</span><b data-count="<?php echo e($counts['menunggu']); ?>">0</b><em style="color:var(--bad)">Belum diproses</em></div>
    <div class="card k"><span>Diproses</span><b data-count="<?php echo e($counts['diproses']); ?>">0</b><em style="color:var(--warn)">Sedang ditangani</em></div>
    <div class="card k"><span>Selesai</span><b data-count="<?php echo e($counts['selesai']); ?>">0</b><em style="color:var(--ok)">Sudah selesai</em></div>
  </div>
  <div class="card b12">
    <div class="ch"><h3>Riwayat pengaduan terbaru</h3></div>
    <?php if($latestReports->isEmpty()): ?>
      <div class="empty"><b>Belum ada pengaduan</b>Buat pengaduan pertama Anda dari menu Buat Pengaduan.</div>
    <?php else: ?>
      <div class="tw"><table><thead><tr><th>Pengaduan</th><th>Kategori</th><th>Lokasi</th><th>Status</th><th>Tanggal</th></tr></thead><tbody>
        <?php $__currentLoopData = $latestReports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php $status = $report->aspirasi->status ?? 'baru'; ?>
          <tr><td><b><?php echo e($report->Ket); ?></b></td><td><?php echo e($report->kategori->ket_kategori ?? '-'); ?></td><td><?php echo e($report->Lokasi); ?></td><td><span class="badge <?php echo e($status === 'selesai' ? 'o' : ($status === 'baru' ? 'b' : 'w')); ?>"><?php echo e(ucfirst($status)); ?></span></td><td><?php echo e($report->created_at?->format('d/m/Y')); ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody></table></div>
    <?php endif; ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\siswa\dasbor.blade.php ENDPATH**/ ?>