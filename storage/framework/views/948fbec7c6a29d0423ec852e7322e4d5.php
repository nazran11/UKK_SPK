
<?php $__env->startSection('title', $reportTitle); ?>
<?php $__env->startSection('role', 'admin'); ?>
<?php $__env->startSection('role_label', 'Admin'); ?>
<?php $__env->startSection('crumb', 'Laporan / ' . $reportTitle); ?>
<?php $__env->startSection('initial', substr(Auth::user()->nama ?? Auth::user()->username, 0, 1)); ?>
<?php $__env->startSection('name', Auth::user()->nama ?? Auth::user()->username); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/master.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/report-filter.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/report-layout.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="master-page report-page">
    <div class="ph"><div><h1><?php echo e($reportTitle); ?></h1><p><?php echo e($reportDescription); ?></p></div></div>
    <div class="master-kpi report-kpi report-kpi-compact">
        <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card"><span><?php echo e($stat['label']); ?></span><b><?php echo e(number_format((int) $stat['value'], 0, ',', '.')); ?></b><em>Data aktual</em></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php
        $dateFields = collect($filterFields)->where('type', 'date')->values();
        $selectFields = collect($filterFields)->where('type', 'select')->values();
    ?>
    <form class="card report-filter report-filter-clean summary-report-filter <?php echo e($selectFields->isEmpty() ? 'summary-report-dates-only' : ''); ?>" method="GET" action="<?php echo e($filterAction); ?>" autocomplete="off">
        <?php if($dateFields->isNotEmpty()): ?>
            <div class="report-dates">
                <?php $__currentLoopData = $dateFields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="fg"><label><?php echo e($field['label']); ?></label><input class="in" type="date" name="<?php echo e($field['name']); ?>" value="<?php echo e(request($field['name'])); ?>"></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
        <?php if($selectFields->isNotEmpty()): ?>
            <div class="report-selects">
                <?php $__currentLoopData = $selectFields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="fg"><label><?php echo e($field['label']); ?></label>
                        <select class="in" name="<?php echo e($field['name']); ?>">
                            <option value="">Semua <?php echo e(strtolower($field['label'])); ?></option>
                            <?php $__currentLoopData = $field['options']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($option['value']); ?>" <?php if(request($field['name']) == $option['value']): echo 'selected'; endif; ?>><?php echo e($option['label']); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
        <div class="fg"><label>Jumlah data</label><select class="in" name="per_page" onchange="this.form.submit()"><?php $__currentLoopData = [10,25,50,100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perPage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($perPage); ?>" <?php if((int) request('per_page',10)===$perPage): echo 'selected'; endif; ?>><?php echo e($perPage); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="mf"><button class="btn" type="submit">Filter</button><a class="btn out" href="<?php echo e($filterAction); ?>">Reset</a></div>
    </form>
    <?php
        $printRoute = null;
        $pdfRoute = null;
        $csvRoute = null;
        if (($reportTitle ?? '') === 'Laporan Penanganan Pengaduan') {
            $printRoute = route('admin.reports.print', request()->query());
            $pdfRoute = route('admin.reports.pdf.penanganan', request()->query());
            $csvRoute = route('admin.reports.csv.penanganan', request()->query());
        } elseif (($reportTitle ?? '') === 'Laporan Kinerja Petugas') {
            $pdfRoute = route('admin.reports.pdf.kinerja', request()->query());
            $csvRoute = route('admin.reports.csv.kinerja', request()->query());
        } elseif (($reportTitle ?? '') === 'Laporan Kerusakan Sarana') {
            $pdfRoute = route('admin.reports.pdf.kerusakan', request()->query());
            $csvRoute = route('admin.reports.csv.kerusakan', request()->query());
        }
    ?>
    <?php echo $__env->make('partials.report-export-toolbar', compact('printRoute', 'pdfRoute', 'csvRoute'), array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="card report-table-card">
        <?php if(isset($paginator)): ?><p class="master-filter-summary">Menampilkan <?php echo e($paginator->firstItem() ?: 0); ?> sampai <?php echo e($paginator->lastItem() ?: 0); ?> dari <?php echo e($paginator->total()); ?> laporan</p><?php endif; ?>
        <div class="tw">
        <table id="admin-report-summary-table" class="table table-striped" style="width:100%">
            <thead><tr><th>No.</th><?php $__currentLoopData = $columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th class="<?php echo e(($column['key'] ?? '') === 'printUrl' ? 'c report-action-column no-export' : ''); ?>"><?php echo e($column['label']); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr><td><?php echo e($index + 1); ?></td><?php $__currentLoopData = $columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="<?php echo e(($column['key'] ?? '') === 'printUrl' ? 'c report-action-column no-export' : ''); ?>"><?php if(($column['key'] ?? '') === 'printUrl' && !empty($row['printUrl'])): ?><a class="master-icon-btn master-view report-print-action" href="<?php echo e($row['printUrl']); ?>" target="_blank" rel="noopener" title="Cetak surat laporan" aria-label="Cetak surat laporan"><svg class="i"><use href="#i-print"/></svg></a><?php elseif(($column['key'] ?? '') === 'printUrl'): ?>-<?php else: ?><?php echo e($row[$column['key']] ?? '-'); ?><?php endif; ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php endif; ?>
            </tbody>
        </table>
        </div>
        <?php if(isset($paginator) && $paginator->hasPages()): ?><div class="master-pagination"><?php echo e($paginator->links()); ?></div><?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\admin\reports\summary.blade.php ENDPATH**/ ?>