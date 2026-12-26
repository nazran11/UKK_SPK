
<?php $__env->startSection('title','Penanganan'); ?>
<?php $__env->startSection('role', Auth::user()->role); ?>
<?php $__env->startSection('role_label', Auth::user()->role === 'petugas' ? 'Petugas' : 'Admin'); ?>
<?php $__env->startSection('crumb','Transaksi / Penanganan'); ?>
<?php $__env->startSection('name', Auth::user()->nama ?: Auth::user()->username); ?>
<?php $__env->startSection('initial', strtoupper(substr(Auth::user()->username, 0, 1))); ?>

<?php $__env->startPush('scripts'); ?><script src="<?php echo e(asset('js/utama.js')); ?>" defer></script><?php $__env->stopPush(); ?>
<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/utama.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/pengaduan.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="master-page">
  <div class="ph"><div><h1>Penanganan pengaduan</h1><p>Perbarui progres dan dokumentasi penanganan.</p></div></div>
  <div class="card master-data-card">
    <form class="master-filter-form complaint-filter complaint-filter-six" method="GET" action="<?php echo e(Auth::user()->role === 'petugas' ? route('petugas.pengaduan.daftar') : route('admin.transaksi.handling')); ?>" data-filter-form>
      <div class="search-field"><label class="form-label" for="handling-search">Pencarian pengaduan</label><input id="handling-search" class="in form-control" type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nomor, pelapor, judul, atau lokasi"></div>
      <div class="field"><label class="form-label" for="handling-category">Filter kategori</label><select id="handling-category" class="in form-select" name="kategori"><option value="">Semua kategori</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($category->idkategori); ?>" <?php if(request('kategori')==$category->idkategori): echo 'selected'; endif; ?>><?php echo e($category->ket_kategori); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
      <div class="field"><label class="form-label" for="handling-status">Filter status</label><select id="handling-status" class="in form-select" name="status"><option value="">Semua status</option><option value="ditugaskan" <?php if(request('status')==='ditugaskan'): echo 'selected'; endif; ?>>Ditugaskan</option><option value="diproses" <?php if(request('status')==='diproses'): echo 'selected'; endif; ?>>Diproses</option><option value="dikerjakan" <?php if(request('status')==='dikerjakan'): echo 'selected'; endif; ?>>Dikerjakan</option></select></div>
      <div class="field"><label class="form-label" for="handling-date">Tanggal pengaduan</label><input id="handling-date" class="in form-control" type="date" name="tanggal" value="<?php echo e(request('tanggal')); ?>"></div>
      <div class="field"><label class="form-label" for="handling-sort">Urutkan berdasarkan</label><select id="handling-sort" class="in form-select" name="sort"><option value="latest" <?php if(request('sort','latest')==='latest'): echo 'selected'; endif; ?>>Terbaru</option><option value="oldest" <?php if(request('sort')==='oldest'): echo 'selected'; endif; ?>>Terlama</option></select></div>
      <div class="field master-filter-reset"><label class="form-label" aria-hidden="true">&nbsp;</label><button class="btn btn-outline-secondary out" type="button" data-master-reset="<?php echo e(Auth::user()->role === 'petugas' ? route('petugas.pengaduan.daftar') : route('admin.transaksi.handling')); ?>">Reset</button></div>
    </form>
    <p class="master-filter-summary">Menampilkan <?php echo e($reports->count()); ?> dari <?php echo e($reports->total()); ?> penanganan</p>
    <div class="tw">
      <table>
        <thead><tr><th>Nomor</th><th>Siswa</th><th>Lokasi</th><th>Petugas</th><th>Progres</th><th>Status</th><th style="width:130px"></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <?php
            $aspirasi = $report->aspirasi;
            $canProgress = Auth::user()->role === 'admin' || (int) $aspirasi->idpetugas === (int) (Auth::user()->petugas->idpetugas ?? 0);
          ?>
          <tr>
            <td><b><?php echo e($report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan); ?></b></td>
            <td><?php echo e($report->siswa->nama ?? '-'); ?></td>
            <td><?php echo e($report->Lokasi); ?></td>
            <td><?php echo e($aspirasi->petugas->nama ?? '-'); ?></td>
            <td><div class="progress-track"><i style="width:<?php echo e($aspirasi->progress ?? 0); ?>%"></i></div><small><?php echo e($aspirasi->progress ?? 0); ?>%</small></td>
            <td><span class="badge w"><?php echo e(str_replace('_',' ',ucfirst($aspirasi->status))); ?></span></td>
            <td>
              <div class="master-actions">
                <a class="master-icon-btn master-view" href="<?php echo e(Auth::user()->role === 'admin' ? route('admin.pengaduan.show', $report) : route('petugas.pengaduan.show', $report)); ?>" title="Detail"><svg class="i"><use href="#i-eye"/></svg></a>
                <?php if($canProgress): ?>
                  <button class="master-icon-btn master-edit" type="button" data-open="p-<?php echo e($report->idPelaporan); ?>" title="Perbarui"><svg class="i"><use href="#i-edit"/></svg></button>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="7"><div class="empty"><b>Tidak ada penanganan aktif</b>Pengaduan ditugaskan akan muncul di sini.</div></td></tr>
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
    $canProgress = Auth::user()->role === 'admin' || (int) $aspirasi->idpetugas === (int) (Auth::user()->petugas->idpetugas ?? 0);
  ?>
  <?php if($canProgress): ?>
  <div class="ov" id="p-<?php echo e($report->idPelaporan); ?>">
    <div class="md">
      <h3>Perbarui progres</h3>
      <form method="POST" enctype="multipart/form-data" action="<?php echo e(Auth::user()->role === 'petugas' ? route('petugas.pengaduan.progress', $report) : route('admin.transaksi.progress', $report)); ?>">
        <?php echo csrf_field(); ?>
        <div class="field"><label>Progres (%)</label><input class="in" type="number" name="progress" min="1" max="99" value="<?php echo e($aspirasi->progress ?: 10); ?>" required></div>
        <div class="field"><label>Catatan perkembangan</label><textarea class="in" name="progress_note" rows="3" required><?php echo e($aspirasi->progress_note); ?></textarea></div>
        <div class="field"><label>Foto sebelum/dokumentasi</label><input class="in" type="file" name="foto_sebelum[]" accept=".jpg,.jpeg,.png,.webp" data-image-preview multiple><small>Pilih hingga 5 foto JPG, PNG, atau WEBP; maksimal 4 MB per foto.</small><div class="image-upload-preview" data-image-preview-container hidden></div></div>
        <div class="ac"><button type="button" class="btn out" data-close>Batal</button><button class="btn" type="submit">Simpan progres</button></div>
      </form>
    </div>
  </div>
  <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopPush(); ?>
<?php $__env->startPush('scripts'); ?><script src="<?php echo e(asset('js/pratinjau-gambar.js')); ?>" defer></script><?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\transaksi\penanganan.blade.php ENDPATH**/ ?>