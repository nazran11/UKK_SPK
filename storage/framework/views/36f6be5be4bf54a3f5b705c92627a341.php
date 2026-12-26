
<?php $__env->startSection('title', 'Laporan Pengaduan'); ?>
<?php $__env->startSection('role', 'admin'); ?>
<?php $__env->startSection('role_label', 'Admin'); ?>
<?php $__env->startSection('crumb', 'Laporan'); ?>
<?php $__env->startSection('initial', substr(Auth::user()->nama ?? Auth::user()->username, 0, 1)); ?>
<?php $__env->startSection('name', Auth::user()->nama ?? Auth::user()->username); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/master.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/report-filter.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/report-layout.css')); ?>">
    <style>
        .report-page .report-kpi { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; }
        .report-page .report-kpi .card { min-height:108px; box-sizing:border-box; }
        .report-page form.report-filter-clean { width:100%; box-sizing:border-box; }
        .report-table-card { min-width:0; overflow:hidden; }
        .report-table-card table { min-width: 1450px; }
        .report-table-card th, .report-table-card td { white-space: normal; overflow-wrap: anywhere; }
        @media(max-width:899px){.report-page .report-kpi{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media(max-width:560px){.report-page .report-kpi{grid-template-columns:1fr}.report-table-card{padding:10px!important}}
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="master-page report-page">
        <div class="ph">
            <div>
                <h1>Laporan Pengaduan</h1>
                <p>Data pengaduan aktual dari seluruh aplikasi.</p>
            </div>
        </div>
        <div class="master-kpi report-kpi">
            <div class="card"><span>Total laporan</span><b><?php echo e($stats['total']); ?></b><em>Seluruh hasil filter</em></div>
            <div class="card"><span>Baru</span><b><?php echo e($stats['baru']); ?></b><em>Menunggu tindak lanjut</em></div>
            <div class="card"><span>Diproses</span><b><?php echo e($stats['proses']); ?></b><em>Dalam penanganan</em></div>
            <div class="card"><span>Selesai</span><b><?php echo e($stats['selesai']); ?></b><em><?php echo e($stats['persen']); ?>% penyelesaian</em></div>
        </div>
        <form class="card report-filter report-filter-clean report-filter-index" method="GET" action="<?php echo e(route('admin.reports.index')); ?>" autocomplete="off">
            <div class="report-search"><label>Pencarian</label><input class="in" type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Nomor, pelapor, judul, lokasi..."></div>
            <div class="fg"><label>Kategori</label><select class="in" name="kategori"><option value="">Semua kategori</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($category->idkategori); ?>" <?php if(request('kategori') == $category->idkategori): echo 'selected'; endif; ?>><?php echo e($category->ket_kategori); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div class="fg"><label>Status</label><select class="in" name="status"><option value="">Semua status</option><?php $__currentLoopData = ['baru', 'menunggu_verifikasi', 'menunggu_penugasan', 'ditugaskan', 'diproses', 'dikerjakan', 'selesai', 'ditolak']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($status); ?>" <?php if(request('status') == $status): echo 'selected'; endif; ?>><?php echo e(str_replace('_', ' ', ucfirst($status))); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div class="fg report-location"><label>Lokasi</label><select class="in" name="lokasi"><option value="">Semua lokasi</option><?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($location->id_lokasi); ?>" <?php if(request('lokasi') == $location->id_lokasi): echo 'selected'; endif; ?>><?php echo e($location->nama_lokasi); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div class="report-dates">
                <div class="fg"><label>Dari</label><input class="in" type="date" name="dari" value="<?php echo e(request('dari')); ?>"></div>
                <div class="fg"><label>Sampai</label><input class="in" type="date" name="sampai" value="<?php echo e(request('sampai')); ?>"></div>
            </div>
            <div class="fg"><label>Jumlah data</label><select class="in" name="per_page" onchange="this.form.submit()"><?php $__currentLoopData = [10,25,50,100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perPage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($perPage); ?>" <?php if((int) request('per_page',10)===$perPage): echo 'selected'; endif; ?>><?php echo e($perPage); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div class="mf"><button class="btn" type="submit">Filter</button><a class="btn out" href="<?php echo e(route('admin.reports.index')); ?>">Reset</a></div>
        </form>
        <?php echo $__env->make('partials.report-export-toolbar', [
            'printRoute' => route('admin.reports.surat', request()->query()),
            'pdfRoute' => route('admin.reports.pdf.pengaduan', request()->query()),
            'csvRoute' => route('admin.reports.csv.pengaduan', request()->query()),
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="card report-table-card">
            <p class="master-filter-summary">Menampilkan <?php echo e($reports->firstItem() ?: 0); ?> sampai <?php echo e($reports->lastItem() ?: 0); ?> dari <?php echo e($reports->total()); ?> laporan</p>
            <div class="tw">
            <table id="admin-report-table" class="table table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Pengaduan</th>
                        <th>Pelapor</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Sarana/Judul</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Petugas</th>
                        <th>Progres</th>
                        <th>Status Penanganan</th>
                        <th>Tanggal Selesai</th>
                        <th class="c report-action-column no-export">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td><?php echo e($report->nomor_pengaduan ?: 'PGD-' . $report->idPelaporan); ?></td>
                            <td><?php echo e($report->siswa->nama ?? '-'); ?></td>
                            <td><?php echo e($report->kategori->ket_kategori ?? '-'); ?></td>
                            <td><?php echo e($report->Lokasi ?: '-'); ?></td>
                            <td><?php echo e($report->judul ?: '-'); ?></td>
                            <td><?php echo e($report->created_at?->format('d/m/Y') ?: '-'); ?></td>
                            <td><?php echo e(str_replace('_', ' ', ucfirst($report->aspirasi->status ?? 'baru'))); ?></td>
                            <td><?php echo e($report->aspirasi->petugas->nama ?? '-'); ?></td>
                            <td><?php echo e($report->aspirasi ? ($report->aspirasi->progress ?? 0) . '%' : '-'); ?></td>
                            <td><?php echo e(str_replace('_', ' ', ucfirst($report->aspirasi->status ?? 'baru'))); ?></td>
                            <td><?php echo e($report->aspirasi->completed_at?->format('d/m/Y H:i') ?: '-'); ?></td>
                            <td class="c report-action-column no-export">
                                <a class="master-icon-btn master-view report-print-action" href="<?php echo e(route('admin.reports.surat', ['id' => $report->idPelaporan])); ?>" target="_blank" rel="noopener" title="Cetak surat laporan" aria-label="Cetak surat laporan <?php echo e($report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan); ?>">
                                    <svg class="i"><use href="#i-print" /></svg>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="13"><div class="empty"><b>Tidak ada data laporan</b>Ubah atau reset filter untuk melihat data.</div></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>
            <?php if($reports->hasPages()): ?><div class="master-pagination"><?php echo e($reports->links()); ?></div><?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\admin\reports\index.blade.php ENDPATH**/ ?>