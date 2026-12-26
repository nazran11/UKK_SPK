<?php if($paginator->hasPages()): ?>
<nav class="audit-pagination" role="navigation" aria-label="Navigasi halaman audit log">
  <p class="audit-pagination-info">
    Menampilkan <strong><?php echo e($paginator->firstItem()); ?></strong>-<strong><?php echo e($paginator->lastItem()); ?></strong>
    dari <strong><?php echo e($paginator->total()); ?></strong> aktivitas
  </p>
  <div class="audit-pagination-controls">
    <?php if($paginator->onFirstPage()): ?>
      <span class="audit-page-btn audit-page-btn-disabled" aria-disabled="true" aria-label="Halaman sebelumnya"><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></span>
    <?php else: ?>
      <a class="audit-page-btn" href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev" aria-label="Halaman sebelumnya"><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
    <?php endif; ?>

    <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php if(is_string($element)): ?>
        <span class="audit-page-ellipsis"><?php echo e($element); ?></span>
      <?php endif; ?>
      <?php if(is_array($element)): ?>
        <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php if($page == $paginator->currentPage()): ?>
            <span class="audit-page-btn audit-page-active" aria-current="page"><?php echo e($page); ?></span>
          <?php else: ?>
            <a class="audit-page-btn" href="<?php echo e($url); ?>" aria-label="Ke halaman <?php echo e($page); ?>"><?php echo e($page); ?></a>
          <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php if($paginator->hasMorePages()): ?>
      <a class="audit-page-btn audit-page-next" href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next" aria-label="Halaman berikutnya"><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
    <?php else: ?>
      <span class="audit-page-btn audit-page-btn-disabled" aria-disabled="true" aria-label="Halaman berikutnya"><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></span>
    <?php endif; ?>
  </div>
</nav>
<?php endif; ?>
<?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views/vendor/pagination/audit.blade.php ENDPATH**/ ?>