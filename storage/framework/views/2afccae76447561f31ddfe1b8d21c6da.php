
<?php $__env->startSection('title', 'Verifikasi Pengaduan'); ?>
<?php $__env->startSection('role', 'admin'); ?>
<?php $__env->startSection('role_label', 'Admin'); ?>
<?php $__env->startSection('crumb', 'Transaksi / Verifikasi'); ?>
<?php $__env->startSection('name', 'Admin Sekolah'); ?>
<?php $__env->startSection('initial', 'A'); ?>
<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/utama.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/pengaduan.css')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?><div class="master-page">
        <div class="ph">
            <div>
                <h1>Verifikasi pengaduan</h1>
                <p>Tinjau bukti, lokasi, dan kategori sebelum penugasan.</p>
            </div>
        </div>
        <div class="card master-data-card">
            <div class="tw">
                <table>
                    <thead>
                        <tr>
                            <th>Nomor</th>
                            <th>Pelapor</th>
                            <th>Judul</th>
                            <th>Lokasi</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th style="width:116px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><b><?php echo e($report->nomor_pengaduan ?: 'PGD-' . $report->idPelaporan); ?></b></td>
                                <td><?php echo e($report->siswa->nama ?? '-'); ?></td>
                                <td><?php echo e($report->judul ?: $report->Ket); ?></td>
                                <td><?php echo e($report->Lokasi); ?></td>
                                <td><?php echo e($report->kategori->ket_kategori ?? '-'); ?></td>
                                <td><?php echo e($report->created_at?->format('d/m/Y')); ?></td>
                                <td>
                                    <div class="master-actions"><a class="master-icon-btn master-view"
                                            href="<?php echo e(route('admin.pengaduan.show', $report)); ?>" title="Detail"><svg
                                                class="i">
                                                <use href="#i-eye" />
                                            </svg></a><button class="master-icon-btn master-edit" type="button"
                                            data-open="v-<?php echo e($report->idPelaporan); ?>" title="Terima"><svg class="i">
                                                <use href="#i-check" />
                                            </svg></button><button class="master-icon-btn master-delete" type="button"
                                            data-open="r-<?php echo e($report->idPelaporan); ?>" title="Tolak"><svg class="i">
                                                <use href="#i-trash" />
                                            </svg></button></div>
                                </td>
                        </tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr>
                                <td colspan="7">
                                    <div class="empty"><b>Tidak ada data verifikasi</b>Semua pengaduan sudah diperiksa.
                                    </div>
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

<?php $__env->startPush('modals'); ?>
<?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="ov" id="v-<?php echo e($report->idPelaporan); ?>">
        <div class="md">
            <h3>Terima pengaduan?</h3>
            <p><?php echo e($report->nomor_pengaduan ?: 'PGD-' . $report->idPelaporan); ?></p>
            <form method="POST" action="<?php echo e(route('admin.transaksi.accept', $report)); ?>"><?php echo csrf_field(); ?><div class="field">
                    <label>Catatan</label>
                    <textarea class="in" name="keterangan" rows="3"></textarea>
                </div>
                <div class="ac"><button type="button" class="btn out" data-close>Batal</button><button
                        class="btn" type="submit">Terima</button></div>
            </form>
        </div>
    </div>
    <div class="ov" id="r-<?php echo e($report->idPelaporan); ?>">
        <div class="md">
            <h3>Tolak pengaduan?</h3>
            <form method="POST" action="<?php echo e(route('admin.transaksi.reject', $report)); ?>"><?php echo csrf_field(); ?><div class="field">
                    <label>Alasan wajib</label>
                    <textarea class="in" name="alasan" rows="3" required></textarea>
                </div>
                <div class="ac"><button type="button" class="btn out" data-close>Batal</button><button
                        class="btn danger" type="submit">Tolak</button></div>
            </form>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\transaksi\verifikasi.blade.php ENDPATH**/ ?>