
<?php $__env->startSection('title','Detail Pengaduan'); ?><?php $__env->startSection('role','admin'); ?><?php $__env->startSection('role_label','Admin'); ?><?php $__env->startSection('crumb','Pengaduan / Detail'); ?><?php $__env->startSection('name','Admin Sekolah'); ?><?php $__env->startSection('initial','A'); ?>
<?php $__env->startPush('styles'); ?><link rel="stylesheet" href="<?php echo e(asset('css/utama.css')); ?>"><link rel="stylesheet" href="<?php echo e(asset('css/pengaduan.css')); ?>"><?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<?php
  $a = $pengaduan->aspirasi;
  $status = $a->status ?? 'baru';
  $buktiList = $pengaduan->lampiran->map(fn ($item) => ['url' => $item->url_tampilan, 'nama' => $item->nama_file])->filter(fn ($item) => $item['url'])->values();
  if ($buktiList->isEmpty() && $pengaduan->foto_bukti_url) $buktiList->push(['url' => $pengaduan->foto_bukti_url, 'nama' => 'Foto bukti']);
  $lampiranPenanganan = $a?->lampiran ?? collect();
  $sebelumList = $lampiranPenanganan->whereIn('tahap', ['sebelum', 'proses'])->map(fn ($item) => ['url' => $item->url_tampilan, 'nama' => $item->nama_file])->filter(fn ($item) => $item['url'])->values();
  $sesudahList = $lampiranPenanganan->where('tahap', 'sesudah')->map(fn ($item) => ['url' => $item->url_tampilan, 'nama' => $item->nama_file])->filter(fn ($item) => $item['url'])->values();
  if ($sebelumList->isEmpty() && $a?->foto_sebelum_url) $sebelumList->push(['url' => $a->foto_sebelum_url, 'nama' => 'Foto sebelum']);
  if ($sesudahList->isEmpty() && $a?->foto_sesudah_url) $sesudahList->push(['url' => $a->foto_sesudah_url, 'nama' => 'Foto sesudah']);
?>
<div class="master-page complaint-detail">
  <div class="ph"><div><h1><?php echo e($pengaduan->judul ?: 'Detail pengaduan'); ?></h1><p><?php echo e($pengaduan->nomor_pengaduan ?: 'PGD-'.$pengaduan->idPelaporan); ?></p></div><span class="badge <?php echo e($status==='selesai'?'o':($status==='ditolak'?'b':'w')); ?>"><?php echo e(str_replace('_',' ',ucfirst($status))); ?></span></div>
  <div class="complaint-grid">
    <section class="card"><h3>Informasi pelapor</h3><dl class="detail-list"><div><dt>Nama siswa</dt><dd><?php echo e($pengaduan->siswa->nama ?? '-'); ?></dd></div><div><dt>Kelas</dt><dd><?php echo e($pengaduan->siswa->kelas ?? '-'); ?></dd></div><div><dt>NIS</dt><dd><?php echo e($pengaduan->nis); ?></dd></div><div><dt>Email akun</dt><dd><?php echo e($pengaduan->siswa->user->email ?? '-'); ?></dd></div></dl></section>
    <section class="card"><h3>Lokasi dan kategori</h3><dl class="detail-list"><div><dt>Lokasi</dt><dd><?php echo e($pengaduan->Lokasi); ?></dd></div><div><dt>Kategori</dt><dd><?php echo e($pengaduan->kategori->ket_kategori ?? '-'); ?></dd></div><div><dt>Diajukan</dt><dd><?php echo e($pengaduan->created_at?->format('d/m/Y H:i')); ?></dd></div><div><dt>Petugas</dt><dd><?php echo e($a->petugas->nama ?? '-'); ?></dd></div></dl></section>
    <section class="card complaint-description"><h3>Deskripsi</h3><p><?php echo e($pengaduan->Ket); ?></p></section>
    <section class="card"><h3>Foto bukti</h3><?php if($buktiList->isNotEmpty()): ?><div class="attachment-gallery"><?php $__currentLoopData = $buktiList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><figure><?php if (isset($component)) { $__componentOriginal4254641d5d0fbef166b066463017de28 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4254641d5d0fbef166b066463017de28 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gambar','data' => ['src' => $item['url'],'alt' => 'Foto bukti pengaduan','class' => 'complaint-photo']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gambar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['src' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['url']),'alt' => 'Foto bukti pengaduan','class' => 'complaint-photo']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4254641d5d0fbef166b066463017de28)): ?>
<?php $attributes = $__attributesOriginal4254641d5d0fbef166b066463017de28; ?>
<?php unset($__attributesOriginal4254641d5d0fbef166b066463017de28); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4254641d5d0fbef166b066463017de28)): ?>
<?php $component = $__componentOriginal4254641d5d0fbef166b066463017de28; ?>
<?php unset($__componentOriginal4254641d5d0fbef166b066463017de28); ?>
<?php endif; ?><figcaption><?php echo e($item['nama']); ?></figcaption></figure><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php else: ?><?php if (isset($component)) { $__componentOriginal4254641d5d0fbef166b066463017de28 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4254641d5d0fbef166b066463017de28 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gambar','data' => ['missing' => 'Belum ada foto bukti']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gambar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['missing' => 'Belum ada foto bukti']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4254641d5d0fbef166b066463017de28)): ?>
<?php $attributes = $__attributesOriginal4254641d5d0fbef166b066463017de28; ?>
<?php unset($__attributesOriginal4254641d5d0fbef166b066463017de28); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4254641d5d0fbef166b066463017de28)): ?>
<?php $component = $__componentOriginal4254641d5d0fbef166b066463017de28; ?>
<?php unset($__componentOriginal4254641d5d0fbef166b066463017de28); ?>
<?php endif; ?><?php endif; ?></section>
  </div>
  <section class="card documentation-card">
    <h3>Dokumentasi penanganan</h3>
    <div class="documentation-grid">
      <section class="documentation-stage">
        <div class="documentation-stage-head"><h4>Foto sebelum</h4><span><?php echo e($sebelumList->count()); ?> foto</span></div>
        <div class="attachment-gallery">
          <?php if($sebelumList->isNotEmpty()): ?>
            <?php $__currentLoopData = $sebelumList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <figure>
                <a class="documentation-image-link" href="<?php echo e($item['url']); ?>" target="_blank" rel="noopener">
                  <?php if (isset($component)) { $__componentOriginal4254641d5d0fbef166b066463017de28 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4254641d5d0fbef166b066463017de28 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gambar','data' => ['src' => $item['url'],'alt' => 'Foto sebelum penanganan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gambar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['src' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['url']),'alt' => 'Foto sebelum penanganan']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4254641d5d0fbef166b066463017de28)): ?>
<?php $attributes = $__attributesOriginal4254641d5d0fbef166b066463017de28; ?>
<?php unset($__attributesOriginal4254641d5d0fbef166b066463017de28); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4254641d5d0fbef166b066463017de28)): ?>
<?php $component = $__componentOriginal4254641d5d0fbef166b066463017de28; ?>
<?php unset($__componentOriginal4254641d5d0fbef166b066463017de28); ?>
<?php endif; ?>
                </a>
                <figcaption><?php echo e($item['nama']); ?></figcaption>
              </figure>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <?php else: ?>
            <div class="documentation-empty">
              <svg class="i"><use href="#i-image"/></svg>
              <strong>Belum ada foto sebelum</strong>
            </div>
          <?php endif; ?>
        </div>
      </section>
      <section class="documentation-stage">
        <div class="documentation-stage-head"><h4>Foto sesudah</h4><span><?php echo e($sesudahList->count()); ?> foto</span></div>
        <div class="attachment-gallery">
          <?php if($sesudahList->isNotEmpty()): ?>
            <?php $__currentLoopData = $sesudahList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <figure>
                <a class="documentation-image-link" href="<?php echo e($item['url']); ?>" target="_blank" rel="noopener">
                  <?php if (isset($component)) { $__componentOriginal4254641d5d0fbef166b066463017de28 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4254641d5d0fbef166b066463017de28 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gambar','data' => ['src' => $item['url'],'alt' => 'Foto sesudah penanganan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gambar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['src' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['url']),'alt' => 'Foto sesudah penanganan']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4254641d5d0fbef166b066463017de28)): ?>
<?php $attributes = $__attributesOriginal4254641d5d0fbef166b066463017de28; ?>
<?php unset($__attributesOriginal4254641d5d0fbef166b066463017de28); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4254641d5d0fbef166b066463017de28)): ?>
<?php $component = $__componentOriginal4254641d5d0fbef166b066463017de28; ?>
<?php unset($__componentOriginal4254641d5d0fbef166b066463017de28); ?>
<?php endif; ?>
                </a>
                <figcaption><?php echo e($item['nama']); ?></figcaption>
              </figure>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <?php else: ?>
            <div class="documentation-empty">
              <svg class="i"><use href="#i-image"/></svg>
              <strong>Belum ada foto sesudah</strong>
            </div>
          <?php endif; ?>
        </div>
      </section>
    </div>
  </section>
  <section class="card"><h3>Riwayat status</h3><div class="complaint-timeline"><?php $__empty_1 = true; $__currentLoopData = $pengaduan->history->sortByDesc('created_at'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div><b><?php echo e($item->aktivitas); ?></b><span><?php echo e($item->created_at?->format('d/m/Y H:i')); ?> · <?php echo e($item->user->username ?? 'Sistem'); ?></span><p><?php echo e($item->keterangan ?: '-'); ?></p></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="empty"><b>Belum ada riwayat</b></div><?php endif; ?></div></section>
  <div class="ac"><a class="btn out" href="<?php echo e(route('admin.pengaduan.daftar')); ?>">Kembali</a><?php if($pengaduan->conversation): ?><a class="btn" href="<?php echo e(route('chat.show',$pengaduan->conversation)); ?>">Lihat percakapan</a><?php endif; ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views/pengaduan/rincian.blade.php ENDPATH**/ ?>