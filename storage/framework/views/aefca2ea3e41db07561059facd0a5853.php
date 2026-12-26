
<?php $__env->startSection('title', 'Pengaduan Diproses'); ?><?php $__env->startSection('role', 'admin'); ?><?php $__env->startSection('role_label', 'Admin'); ?><?php $__env->startSection('crumb',
'Pengaduan / Diproses'); ?><?php $__env->startSection('name', 'Admin Sekolah'); ?><?php $__env->startSection('initial', 'A'); ?>
<?php $__env->startPush('scripts'); ?><script src="<?php echo e(asset('js/utama.js')); ?>" defer></script><?php $__env->stopPush(); ?>
<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/utama.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/pengaduan.css')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
    <div class="master-page">
        <div class="ph">
            <div>
                <h1>Pengaduan diproses</h1>
                <p>Pantau progres penanganan petugas.</p>
            </div>
        </div>
        <div class="card master-data-card">
            <form class="master-filter-form complaint-filter complaint-filter-six" method="GET" action="<?php echo e(route('admin.pengaduan.diproses')); ?>" data-filter-form>
                <div class="search-field"><label class="form-label" for="processing-search">Pencarian pengaduan</label><input id="processing-search" class="in form-control" type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nomor, pelapor, judul, atau lokasi"></div>
                <div class="field"><label class="form-label" for="processing-category">Filter kategori</label><select id="processing-category" class="in form-select" name="kategori"><option value="">Semua kategori</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($category->idkategori); ?>" <?php if(request('kategori')==$category->idkategori): echo 'selected'; endif; ?>><?php echo e($category->ket_kategori); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div class="field"><label class="form-label" for="processing-officer">Filter petugas</label><select id="processing-officer" class="in form-select" name="petugas"><option value="">Semua petugas</option><?php $__currentLoopData = $petugas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $officer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($officer->idpetugas); ?>" <?php if(request('petugas')==$officer->idpetugas): echo 'selected'; endif; ?>><?php echo e($officer->nama); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div class="field"><label class="form-label" for="processing-date">Tanggal pengaduan</label><input id="processing-date" class="in form-control" type="date" name="tanggal" value="<?php echo e(request('tanggal')); ?>"></div>
                <div class="field"><label class="form-label" for="processing-sort">Urutkan berdasarkan</label><select id="processing-sort" class="in form-select" name="sort"><option value="latest" <?php if(request('sort','latest')==='latest'): echo 'selected'; endif; ?>>Terbaru</option><option value="oldest" <?php if(request('sort')==='oldest'): echo 'selected'; endif; ?>>Terlama</option></select></div>
                <div class="field master-filter-reset"><label class="form-label" aria-hidden="true">&nbsp;</label><button class="btn btn-outline-secondary out" type="button" data-master-reset="<?php echo e(route('admin.pengaduan.diproses')); ?>">Reset</button></div>
            </form>
            <p class="master-filter-summary">Menampilkan <?php echo e($reports->count()); ?> dari <?php echo e($reports->total()); ?> pengaduan diproses</p>
            <div class="tw">
                <table>
                    <thead>
                        <tr>
                            <th>Nomor</th>
                            <th>Siswa</th>
                            <th>Lokasi</th>
                            <th>Petugas</th>
                            <th>Mulai</th>
                            <th>Progres</th>
                            <th>Status</th>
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
                                <td><?php echo e($a->started_at?->format('d/m/Y') ?: '-'); ?></td>
                                <td>
                                    <div class="progress-track"><i style="width:<?php echo e($a->progress ?? 0); ?>%"></i></div>
                                    <small><?php echo e($a->progress ?? 0); ?>%</small>
                                </td>
                                <td><span class="badge w"><?php echo e(str_replace('_', ' ', ucfirst($a->status))); ?></span></td>
                                <td>
                                    <div class="master-actions"><a class="master-icon-btn master-view"
                                            href="<?php echo e(route('admin.pengaduan.show', $report)); ?>" title="Detail"><svg
                                                class="i">
                                                <use href="#i-eye" />
                                            </svg></a></div>
                                </td>
                        </tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr>
                                <td colspan="8">
                                    <div class="empty"><b>Tidak ada pengaduan diproses</b>Pengaduan yang ditugaskan akan
                                        muncul di sini.</div>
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\pengaduan\diproses.blade.php ENDPATH**/ ?>