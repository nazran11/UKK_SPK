<?php $__env->startPush('styles'); ?><link rel="stylesheet" href="<?php echo e(asset('css/halaman-peran.css')); ?>"><?php $__env->stopPush(); ?>
<?php $__env->startSection('title','Dashboard Petugas'); ?><?php $__env->startSection('role','petugas'); ?><?php $__env->startSection('role_label','Petugas'); ?><?php $__env->startSection('crumb','Dashboard'); ?><?php $__env->startSection('name', $petugas->nama ?? 'Petugas'); ?><?php $__env->startSection('initial', strtoupper(substr($petugas->nama ?? 'P', 0, 1))); ?>
<?php $__env->startSection('content'); ?>
  <div class="ph"><div><h1><span data-greet>Selamat datang</span>, <?php echo e($petugas->nama ?? 'Petugas'); ?></h1><p>Pantau tugas penanganan yang ditugaskan kepada akun Anda.</p></div></div>
  <div class="board">
    <div class="kpi">
      <div class="card k"><span>Total ditangani</span><b data-count="<?php echo e($counts['total']); ?>">0</b><em>Pengaduan terkait akun</em></div>
      <div class="card k"><span>Menunggu</span><b data-count="<?php echo e($counts['baru']); ?>">0</b><em style="color:var(--bad)">Perlu ditinjau</em></div>
      <div class="card k"><span>Diproses</span><b data-count="<?php echo e($counts['diproses']); ?>">0</b><em style="color:var(--warn)">Sedang dikerjakan</em></div>
      <div class="card k"><span>Selesai</span><b data-count="<?php echo e($counts['selesai']); ?>">0</b><em style="color:var(--ok)">Tugas terselesaikan</em></div>
    </div>
    <div class="card b12">
      <div class="ch"><h3>Daftar pengaduan ditangani</h3></div>
      <?php if($latestReports->isEmpty()): ?>
        <div class="empty"><b>Belum ada tugas</b>Tidak ada pengaduan yang ditugaskan kepada akun ini.</div>
      <?php else: ?>
        <div class="tw"><table><thead><tr><th>Pengaduan</th><th>Siswa</th><th>Lokasi</th><th>Status</th></tr></thead><tbody>
          <?php $__currentLoopData = $latestReports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $input = $report->inputAspirasi; ?>
            <tr><td><a href="<?php echo e(route('petugas.pengaduan.show',$input)); ?>"><b><?php echo e($input->Ket ?? '-'); ?></b></a></td><td><?php echo e($input->siswa->nama ?? '-'); ?></td><td><?php echo e($input->Lokasi ?? '-'); ?></td><td><span class="badge <?php echo e($report->status === 'selesai' ? 'o' : ($report->status === 'baru' ? 'b' : 'w')); ?>"><?php echo e(ucfirst($report->status)); ?></span></td></tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody></table></div>
      <?php endif; ?>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views/petugas/dasbor.blade.php ENDPATH**/ ?>