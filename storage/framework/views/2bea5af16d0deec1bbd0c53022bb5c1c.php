
<?php $__env->startSection('title','Semua Pengaduan'); ?><?php $__env->startSection('role','admin'); ?><?php $__env->startSection('role_label','Admin'); ?><?php $__env->startSection('crumb','Pengaduan / Semua Pengaduan'); ?><?php $__env->startSection('name','Admin Sekolah'); ?><?php $__env->startSection('initial','A'); ?>
<?php $__env->startPush('styles'); ?><link rel="stylesheet" href="<?php echo e(asset('css/utama.css')); ?>"><link rel="stylesheet" href="<?php echo e(asset('css/pengaduan.css')); ?>"><?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<div class="master-page">
  <div class="ph"><div><h1>Semua pengaduan</h1><p>Daftar seluruh laporan sarana sekolah.</p></div></div>
  <div class="card master-data-card">
    <form class="master-filter-form complaint-filter" method="GET" action="<?php echo e(route('admin.pengaduan.daftar')); ?>" data-filter-form>
      <div class="search-field"><input class="in" type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nomor, siswa, judul, atau lokasi"></div>
      <select class="in" name="status"><option value="">Semua status</option><?php $__currentLoopData = ['baru'=>'Baru','menunggu_verifikasi'=>'Menunggu verifikasi','menunggu_penugasan'=>'Menunggu penugasan','ditugaskan'=>'Ditugaskan','dikerjakan'=>'Dikerjakan','ditolak'=>'Ditolak','selesai'=>'Selesai']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if(request('status')==$value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
      <select class="in" name="kategori"><option value="">Semua kategori</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($category->idkategori); ?>" <?php if(request('kategori')==$category->idkategori): echo 'selected'; endif; ?>><?php echo e($category->ket_kategori); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
      <input class="in" type="date" name="tanggal" value="<?php echo e(request('tanggal')); ?>" aria-label="Tanggal pengaduan">
      <button class="btn out" type="button" data-master-reset="<?php echo e(route('admin.pengaduan.daftar')); ?>">Reset</button>
    </form>
    <p class="master-filter-summary">Menampilkan <?php echo e($reports->count()); ?> dari <?php echo e($reports->total()); ?> pengaduan</p>
    <div class="tw"><table><thead><tr><th>Nomor</th><th>Siswa</th><th>Lokasi</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th>Petugas</th><th style="width:116px"></th></tr></thead><tbody>
    <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <?php $aspirasi=$report->aspirasi; $status=$aspirasi->status ?? 'baru'; ?>
      <tr><td><b><?php echo e($report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan); ?></b></td><td><?php echo e($report->siswa->nama ?? '-'); ?><small class="table-muted"><?php echo e($report->siswa->kelas ?? ''); ?></small></td><td><?php echo e($report->Lokasi); ?></td><td><?php echo e($report->kategori->ket_kategori ?? '-'); ?></td><td><?php echo e($report->created_at?->format('d/m/Y')); ?></td><td><span class="badge <?php echo e($status==='selesai'?'o':($status==='ditolak'?'b':'w')); ?>"><?php echo e(str_replace('_',' ',ucfirst($status))); ?></span></td><td><?php echo e($aspirasi->petugas->nama ?? '-'); ?></td><td><div class="master-actions"><a class="master-icon-btn master-view" href="<?php echo e(route('admin.pengaduan.show',$report)); ?>" title="Detail"><svg class="i"><use href="#i-eye"/></svg></a><?php if($report->conversation): ?><a class="master-icon-btn master-edit" href="<?php echo e(route('chat.show',$report->conversation)); ?>" title="Percakapan"><svg class="i"><use href="#i-chat"/></svg></a><?php endif; ?></div></td></tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="8"><div class="empty"><b>Belum ada pengaduan</b>Pengaduan siswa akan muncul di sini.</div></td></tr><?php endif; ?>
    </tbody></table></div>
    <?php if($reports->hasPages()): ?><div class="master-pagination"><?php echo e($reports->links()); ?></div><?php endif; ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\pengaduan\daftar.blade.php ENDPATH**/ ?>