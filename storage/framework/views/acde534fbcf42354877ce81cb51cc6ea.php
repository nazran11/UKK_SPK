<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['src' => null, 'alt' => 'Gambar lampiran', 'class' => '', 'missing' => 'Gambar tidak tersedia']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['src' => null, 'alt' => 'Gambar lampiran', 'class' => '', 'missing' => 'Gambar tidak tersedia']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php if($src): ?>
  <img src="<?php echo e($src); ?>" alt="<?php echo e($alt); ?>" class="<?php echo e($class); ?>" loading="lazy" decoding="async" data-image-fallback>
  <div class="empty image-fallback" hidden><b>Gambar tidak dapat dimuat</b>Periksa file atau alamat gambar.</div>
<?php else: ?>
  <div class="empty"><b><?php echo e($missing); ?></b></div>
<?php endif; ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views/components/gambar.blade.php ENDPATH**/ ?>