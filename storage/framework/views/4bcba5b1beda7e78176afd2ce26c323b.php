
<?php $__env->startSection('title', 'Pengaduan Selesai'); ?><?php $__env->startSection('role', 'admin'); ?><?php $__env->startSection('role_label', 'Admin'); ?><?php $__env->startSection('crumb',
'Pengaduan / Selesai'); ?><?php $__env->startSection('name', 'Admin Sekolah'); ?><?php $__env->startSection('initial', 'A'); ?>
<?php $__env->startPush('scripts'); ?><script src="<?php echo e(asset('js/utama.js')); ?>" defer></script><?php $__env->stopPush(); ?>
<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/utama.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/pengaduan.css')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
    <div class="master-page">
        <div class="ph">
            <div>
                <h1>Pengaduan selesai</h1>
                <p>Arsip laporan yang telah ditangani.</p>
            </div>
        </div>
        <div class="card master-data-card">
            <form class="master-filter-form complaint-filter complaint-filter-five" method="GET" action="<?php echo e(route('admin.pengaduan.selesai')); ?>" data-filter-form>
                <div class="search-field"><label class="form-label" for="completed-search">Pencarian pengaduan</label><input id="completed-search" class="in form-control" type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nomor, pelapor, judul, atau lokasi"></div>
                <div class="field"><label class="form-label" for="completed-category">Filter kategori</label><select id="completed-category" class="in form-select" name="kategori"><option value="">Semua kategori</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($category->idkategori); ?>" <?php if(request('kategori')==$category->idkategori): echo 'selected'; endif; ?>><?php echo e($category->ket_kategori); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div class="field"><label class="form-label" for="completed-date">Tanggal pengaduan</label><input id="completed-date" class="in form-control" type="date" name="tanggal" value="<?php echo e(request('tanggal')); ?>"></div>
                <div class="field"><label class="form-label" for="completed-sort">Urutkan berdasarkan</label><select id="completed-sort" class="in form-select" name="sort"><option value="latest" <?php if(request('sort','latest')==='latest'): echo 'selected'; endif; ?>>Terbaru</option><option value="oldest" <?php if(request('sort')==='oldest'): echo 'selected'; endif; ?>>Terlama</option></select></div>
                <div class="field master-filter-reset"><label class="form-label" aria-hidden="true">&nbsp;</label><button class="btn btn-outline-secondary out" type="button" data-master-reset="<?php echo e(route('admin.pengaduan.selesai')); ?>">Reset</button></div>
            </form>
            <p class="master-filter-summary">Menampilkan <?php echo e($reports->count()); ?> dari <?php echo e($reports->total()); ?> pengaduan selesai</p>
            <div class="tw">
                <table>
                    <thead>
                        <tr>
                            <th>Nomor</th>
                            <th>Pelapor</th>
                            <th>Lokasi</th>
                            <th>Petugas</th>
                            <th>Diajukan</th>
                            <th>Selesai</th>
                            <th>Hasil</th>
                            <th style="width:70px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php $a=$report->aspirasi; ?>
                            <tr>
                                <td><b><?php echo e($report->nomor_pengaduan ?: 'PGD-' . $report->idPelaporan); ?></b></td>
                                <td><?php echo e($report->siswa->nama ?? '-'); ?></td>
                                <td><?php echo e($report->Lokasi); ?></td>
                                <td><?php echo e($a->petugas->nama ?? '-'); ?></td>
                                <td><?php echo e($report->created_at?->format('d/m/Y')); ?></td>
                                <td><?php echo e($a->completed_at?->format('d/m/Y') ?: '-'); ?></td>
                                <td><?php echo e($a->resolution_note ?: '-'); ?></td>
                                <td><a class="master-icon-btn master-view" href="<?php echo e(route('admin.pengaduan.show', $report)); ?>"
                                        title="Detail"><svg class="i">
                                            <use href="#i-eye" />
                                        </svg></a></td>
                        </tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr>
                                <td colspan="8">
                                    <div class="empty"><b>Belum ada pengaduan selesai</b>Pengaduan yang sudah diselesaikan
                                        akan menjadi arsip di sini.</div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if($reports->hasPages()): ?>
                <div class="master-pagination"><?php echo e($reports->links()); ?></div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\pengaduan\selesai.blade.php ENDPATH**/ ?>