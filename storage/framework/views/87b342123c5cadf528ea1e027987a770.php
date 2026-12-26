
<?php $__env->startSection('title','Pengaduan Saya'); ?><?php $__env->startSection('role','siswa'); ?><?php $__env->startSection('role_label','Siswa'); ?><?php $__env->startSection('crumb','Pengaduan Saya'); ?><?php $__env->startSection('name',Auth::user()->nama ?: Auth::user()->username); ?><?php $__env->startSection('initial',strtoupper(substr(Auth::user()->username,0,1))); ?>
<?php $__env->startPush('styles'); ?><link rel="stylesheet" href="<?php echo e(asset('css/utama.css')); ?>"><link rel="stylesheet" href="<?php echo e(asset('css/halaman-peran.css')); ?>"><?php $__env->stopPush(); ?>
<?php $__env->startPush('scripts'); ?><script src="<?php echo e(asset('js/utama.js')); ?>" defer></script><?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<div class="master-page role-page">
  <div class="ph"><div><h1>Pengaduan saya</h1><p>Kelola dan pantau seluruh laporan yang Anda ajukan.</p></div><a class="btn" href="<?php echo e(route('siswa.buat-pengaduan')); ?>">Buat pengaduan</a></div>
  <div class="card master-data-card">
    <form class="master-filter-form role-filter" method="GET" action="<?php echo e(route('siswa.pengaduan.daftar')); ?>" data-filter-form data-live-table-form data-live-results="[data-student-reports]">
      <div class="search-field"><label class="form-label" for="student-complaint-search">Pencarian pengaduan</label><input id="student-complaint-search" class="in form-control" type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nomor, judul, atau lokasi"></div>
      <div class="field"><label class="form-label" for="student-complaint-category">Filter kategori</label><select id="student-complaint-category" class="in form-select" name="kategori"><option value="">Semua kategori</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($category->idkategori); ?>" <?php if(request('kategori')==$category->idkategori): echo 'selected'; endif; ?>><?php echo e($category->ket_kategori); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
      <div class="field"><label class="form-label" for="student-complaint-status">Filter status</label><select id="student-complaint-status" class="in form-select" name="status"><option value="">Semua status</option><?php $__currentLoopData = ['baru'=>'Baru','menunggu_verifikasi'=>'Menunggu verifikasi','menunggu_penugasan'=>'Menunggu penugasan','ditugaskan'=>'Ditugaskan','dikerjakan'=>'Dikerjakan','selesai'=>'Selesai','ditolak'=>'Ditolak']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if(request('status')==$value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
      <div class="field"><label class="form-label" for="student-complaint-date">Tanggal pengaduan</label><input id="student-complaint-date" class="in form-control" type="date" name="tanggal" value="<?php echo e(request('tanggal')); ?>"></div>
      <div class="field"><label class="form-label" for="student-complaint-sort">Urutkan berdasarkan</label><select id="student-complaint-sort" class="in form-select" name="sort"><option value="latest" <?php if(request('sort','latest')==='latest'): echo 'selected'; endif; ?>>Terbaru</option><option value="oldest" <?php if(request('sort')==='oldest'): echo 'selected'; endif; ?>>Terlama</option></select></div>
      <div class="field master-filter-reset"><label class="form-label" aria-hidden="true">&nbsp;</label><button class="btn btn-outline-secondary out" type="button" data-master-reset="<?php echo e(route('siswa.pengaduan.daftar')); ?>">Reset</button></div>
    </form>
    <div data-student-reports>
    <p class="master-filter-summary">Menampilkan <?php echo e($reports->count()); ?> dari <?php echo e($reports->total()); ?> pengaduan</p>
    <div class="report-grid">
      <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php $aspirasi=$report->aspirasi; $status=$aspirasi->status ?? 'baru'; ?>
        <article class="report-card">
          <div class="report-card-head"><span class="badge <?php echo e($status==='selesai'?'o':($status==='ditolak'?'b':'w')); ?>"><?php echo e(str_replace('_',' ',ucfirst($status))); ?></span><small><?php echo e($report->created_at?->format('d/m/Y')); ?></small></div>
          <h2><?php echo e($report->judul ?: $report->Ket); ?></h2>
          <p><?php echo e($report->Lokasi); ?> · <?php echo e($report->kategori->ket_kategori ?? '-'); ?></p>
          <div class="report-card-foot"><b><?php echo e($report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan); ?></b><a class="btn out sm" href="<?php echo e(route('siswa.pengaduan.show',$report)); ?>">Detail</a></div>
        </article>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="empty role-empty"><b>Belum ada pengaduan</b>Pengaduan yang Anda kirim akan muncul di sini.</div>
      <?php endif; ?>
    </div>
    <?php if($reports->hasPages()): ?><div class="master-pagination"><?php echo e($reports->links()); ?></div><?php endif; ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\siswa\daftar-pengaduan.blade.php ENDPATH**/ ?>