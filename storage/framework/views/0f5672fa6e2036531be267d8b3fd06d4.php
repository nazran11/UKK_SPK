<div class="report-export-toolbar" aria-label="Toolbar laporan">
    <?php if(!empty($printRoute)): ?>
        <a class="report-export-btn" href="<?php echo e($printRoute); ?>" target="_blank" rel="noopener">
            <svg class="i" aria-hidden="true"><use href="#i-print" /></svg>
            <span>Cetak</span>
        </a>
    <?php endif; ?>
    <?php if(!empty($pdfRoute)): ?>
        <a class="report-export-btn" href="<?php echo e($pdfRoute); ?>">
            <svg class="i" aria-hidden="true"><use href="#i-file" /></svg>
            <span>PDF</span>
        </a>
    <?php endif; ?>
    <?php if(!empty($csvRoute)): ?>
        <a class="report-export-btn" href="<?php echo e($csvRoute); ?>">
            <svg class="i" aria-hidden="true"><use href="#i-file" /></svg>
            <span>CSV</span>
        </a>
    <?php endif; ?>
</div>
<?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\partials\report-export-toolbar.blade.php ENDPATH**/ ?>