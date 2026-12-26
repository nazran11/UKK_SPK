<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title><?php echo e($title); ?></title>
    <style>
        @page { size: A4 landscape; margin: 12mm; }
        body { margin: 0; color: #1f2937; font-family: "DejaVu Sans", Arial, sans-serif; font-size: 9px; }
        h1 { margin: 0 0 4px; font-size: 16px; }
        .meta { margin: 0 0 12px; color: #64748b; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { border: 1px solid #dbe3ea; padding: 6px; vertical-align: top; overflow-wrap: anywhere; }
        th { background: #f7f9fc; color: #344054; text-align: left; }
        tr:nth-child(even) td { background: #fafbfc; }
        .footer { margin-top: 10px; text-align: right; color: #64748b; }
    </style>
</head>
<body>
    <h1><?php echo e($title); ?></h1>
    <p class="meta">SMK TI Pembangunan Cimahi | Periode: <?php echo e($period); ?> | Dicetak: <?php echo e(\Carbon\Carbon::now()->locale('id')->translatedFormat('j F Y, H.i')); ?> WIB</p>
    <table>
        <thead>
            <tr><?php $__currentLoopData = $columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th><?php echo e($column); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr><?php $__currentLoopData = $row; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td><?php echo e($value); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="<?php echo e(count($columns)); ?>">Tidak ada data pada filter laporan ini.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <p class="footer">Total data: <?php echo e(count($rows)); ?></p>
</body>
</html>
<?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\laporan\tabel-ekspor.blade.php ENDPATH**/ ?>