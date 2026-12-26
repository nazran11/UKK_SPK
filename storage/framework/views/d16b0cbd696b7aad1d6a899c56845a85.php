<?php $__env->startSection('title', 'Buat Pengaduan'); ?>
<?php $__env->startSection('role', 'siswa'); ?>
<?php $__env->startSection('role_label', 'Siswa'); ?>
<?php $__env->startSection('crumb', 'Buat Pengaduan'); ?>
<?php $__env->startSection('name', Auth::user()->nama ?: Auth::user()->username); ?>
<?php $__env->startSection('initial', strtoupper(substr(Auth::user()->username, 0, 1))); ?>
<?php $__env->startSection('content'); ?>
  <div class="ph complaint-create-heading"><div><h1>Buat pengaduan</h1><p>Ceritakan kerusakan yang Anda temukan.</p></div></div>
  <div class="complaint-create-layout">
  <form class="card complaint-form complaint-create-form" action="<?php echo e(route('siswa.pengaduan.store')); ?>" method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php if($errors->any()): ?><div class="master-validation-summary"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span><?php echo e($error); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php endif; ?>
    <div class="field"><label for="k">Kategori sarana</label><select class="in" id="k" name="id_Kategori" required><option value="">Pilih kategori</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($category->idkategori); ?>" <?php if(old('id_Kategori')==$category->idkategori): echo 'selected'; endif; ?>><?php echo e($category->ket_kategori); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="field"><label for="lokasi">Lokasi</label><select class="in" id="lokasi" name="id_lokasi" required><option value="">Pilih lokasi</option><?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($location->id_lokasi); ?>" data-parent="<?php echo e($location->parent_id); ?>" <?php if(old('id_lokasi')==$location->id_lokasi): echo 'selected'; endif; ?>><?php echo e($location->parent ? $location->parent->nama_lokasi . ' / ' : ''); ?><?php echo e($location->nama_lokasi); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="field"><label for="sarana">Sarana</label><select class="in" id="sarana" name="id_sarana" required><option value="">Pilih sarana</option></select><small id="sarana-info" class="table-muted">Pilih kategori dan lokasi terlebih dahulu.</small></div>
    <div class="field full"><label for="jj">Judul pengaduan</label><input class="in" id="jj" name="judul" value="<?php echo e(old('judul')); ?>" maxlength="255" required></div>
    <div class="field full"><label for="dd">Deskripsi kerusakan</label><textarea class="in" id="dd" name="Ket" rows="4" required><?php echo e(old('Ket')); ?></textarea></div>
    <div class="field full"><label for="foto">Foto bukti</label><input class="in" id="foto" name="foto_bukti[]" type="file" accept=".jpg,.jpeg,.png,.webp" data-image-preview multiple><small>Pilih hingga 5 foto JPG, PNG, atau WEBP; maksimal 4 MB per foto.</small><div class="image-upload-preview" data-image-preview-container hidden></div></div>
    <div class="ac full complaint-form-actions"><a class="btn out" href="<?php echo e(route('siswa.dashboard')); ?>">Batal</a><button class="btn" type="submit">Kirim pengaduan</button></div>
  </form>
  <aside class="card complaint-create-aside">
    <div class="complaint-guide-heading"><span>Ringkasan pengaduan</span><small>Data dipilih langsung dari master</small></div>
    <div class="complaint-selection-preview">
      <div><span>Kategori</span><b data-preview-category>Belum dipilih</b></div>
      <div><span>Lokasi</span><b data-preview-location>Belum dipilih</b></div>
      <div><span>Sarana</span><b data-preview-asset>Belum dipilih</b></div>
    </div>
    <div class="complaint-guide">
      <div><b>1</b><p>Pilih kategori dan lokasi yang sesuai.</p></div>
      <div><b>2</b><p>Pilih sarana yang mengalami kerusakan.</p></div>
      <div><b>3</b><p>Tulis kerusakan singkat dan lampirkan foto jika ada.</p></div>
    </div>
  </aside>
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('js/pratinjau-gambar.js')); ?>" defer></script>
<script>
(function () {
  const category = document.getElementById('k');
  const location = document.getElementById('lokasi');
  const asset = document.getElementById('sarana');
  const info = document.getElementById('sarana-info');
  const previewCategory = document.querySelector('[data-preview-category]');
  const previewLocation = document.querySelector('[data-preview-location]');
  const previewAsset = document.querySelector('[data-preview-asset]');
  <?php
    $assetOptions = [];
    foreach ($assets as $item) {
      $assetOptions[] = [
        'id' => (int) $item->id_sarana,
        'name' => $item->nama_sarana,
        'code' => $item->kode_sarana,
        'category' => (int) $item->idkategori,
        'location' => (int) $item->id_lokasi,
        'condition' => $item->kondisi,
      ];
    }
  ?>
  const assets = <?php echo json_encode($assetOptions, 15, 512) ?>;
  function refreshAssets() {
    if (previewCategory) previewCategory.textContent = category.options[category.selectedIndex]?.text || 'Belum dipilih';
    if (previewLocation) previewLocation.textContent = location.options[location.selectedIndex]?.text || 'Belum dipilih';
    const categoryId = Number(category.value);
    const locationId = Number(location.value);
    const current = Number(asset.value);
    asset.innerHTML = '<option value="">Pilih sarana</option>';
    if (!categoryId || !locationId) { info.textContent = 'Pilih kategori dan lokasi terlebih dahulu.'; return; }
    const matches = assets.filter(function (item) { return item.category === categoryId && item.location === locationId; });
    matches.forEach(function (item) { const option = document.createElement('option'); option.value = item.id; option.textContent = item.name + ' (' + item.code + ')'; if (item.id === current) option.selected = true; asset.appendChild(option); });
    info.textContent = matches.length ? matches.length + ' sarana tersedia.' : 'Tidak ada sarana aktif untuk kombinasi kategori dan lokasi ini.';
  }
  category.addEventListener('change', refreshAssets);
  location.addEventListener('change', refreshAssets);
  asset.addEventListener('change', function () { const item = assets.find(function (row) { return row.id === Number(asset.value); }); if (previewAsset) previewAsset.textContent = item ? item.name + ' (' + item.code + ')' : 'Belum dipilih'; info.textContent = item ? item.code + ' - Kategori dan lokasi sesuai data master. Kondisi: ' + item.condition.replace('_', ' ') : 'Pilih sarana dari data master.'; });
  refreshAssets();
})();
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\siswa\buat-pengaduan.blade.php ENDPATH**/ ?>