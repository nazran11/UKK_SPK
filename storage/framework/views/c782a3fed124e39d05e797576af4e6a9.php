
<?php $__env->startSection('title','Detail Penanganan'); ?><?php $__env->startSection('role','petugas'); ?><?php $__env->startSection('role_label','Petugas'); ?><?php $__env->startSection('crumb','Penanganan / Detail'); ?><?php $__env->startSection('name',Auth::user()->nama ?: Auth::user()->username); ?><?php $__env->startSection('initial',strtoupper(substr(Auth::user()->username,0,1))); ?>
<?php $__env->startPush('styles'); ?><link rel="stylesheet" href="<?php echo e(asset('css/utama.css')); ?>"><link rel="stylesheet" href="<?php echo e(asset('css/halaman-peran.css')); ?>"><?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<?php
  $aspirasi = $pengaduan->aspirasi;
  $status = $aspirasi->status ?? 'baru';
  $lampiranPenanganan = $aspirasi?->lampiran ?? collect();
  $sebelumList = $lampiranPenanganan->whereIn('tahap', ['sebelum', 'proses'])->map(fn ($item) => ['url' => $item->url_tampilan, 'nama' => $item->nama_file])->filter(fn ($item) => $item['url'])->values();
  $sesudahList = $lampiranPenanganan->where('tahap', 'sesudah')->map(fn ($item) => ['url' => $item->url_tampilan, 'nama' => $item->nama_file])->filter(fn ($item) => $item['url'])->values();
  if ($sebelumList->isEmpty() && $aspirasi?->foto_sebelum_url) $sebelumList->push(['url' => $aspirasi->foto_sebelum_url, 'nama' => 'Foto sebelum']);
  if ($sesudahList->isEmpty() && $aspirasi?->foto_sesudah_url) $sesudahList->push(['url' => $aspirasi->foto_sesudah_url, 'nama' => 'Foto sesudah']);
?>
<div class="master-page role-page role-detail">
  <div class="ph"><div><h1><?php echo e($pengaduan->judul ?: 'Detail penanganan'); ?></h1><p><?php echo e($pengaduan->nomor_pengaduan ?: 'PGD-'.$pengaduan->idPelaporan); ?></p></div><span class="badge <?php echo e($status==='selesai'?'o':'w'); ?>"><?php echo e(str_replace('_',' ',ucfirst($status))); ?></span></div>
  <div class="role-detail-grid">
    <section class="card role-info-card"><h2>Informasi pelapor</h2><dl><div><dt>Nama siswa</dt><dd><?php echo e($pengaduan->siswa->nama ?? '-'); ?></dd></div><div><dt>Kelas</dt><dd><?php echo e($pengaduan->siswa->kelas ?? '-'); ?></dd></div><div><dt>Lokasi</dt><dd><?php echo e($pengaduan->Lokasi); ?></dd></div><div><dt>Kategori</dt><dd><?php echo e($pengaduan->kategori->ket_kategori ?? '-'); ?></dd></div></dl></section>
    <section class="card role-info-card"><h2>Perkembangan</h2><div class="role-progress"><span>Progres <?php echo e($aspirasi->progress ?? 0); ?>%</span><div><i style="width:<?php echo e($aspirasi->progress ?? 0); ?>%"></i></div></div><p class="role-description"><?php echo e($aspirasi->progress_note ?: 'Belum ada catatan perkembangan.'); ?></p></section>
  </div>
  <section class="card role-timeline-card documentation-card">
    <h2>Dokumentasi penanganan</h2>
    <div class="documentation-grid">
      <section class="documentation-stage">
        <div class="documentation-stage-head"><h4>Foto sebelum</h4><span><?php echo e($sebelumList->count()); ?> foto</span></div>
        <div class="attachment-gallery">
          <?php if($sebelumList->isNotEmpty()): ?>
            <?php $__currentLoopData = $sebelumList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <figure><a class="documentation-image-link" href="<?php echo e($item['url']); ?>" target="_blank" rel="noopener"><?php if (isset($component)) { $__componentOriginal4254641d5d0fbef166b066463017de28 = $component; } ?>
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
<?php endif; ?></a><figcaption><?php echo e($item['nama']); ?></figcaption></figure>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <?php else: ?>
            <div class="documentation-empty"><svg class="i"><use href="#i-image"/></svg><strong>Belum ada foto sebelum</strong></div>
          <?php endif; ?>
        </div>
      </section>
      <section class="documentation-stage">
        <div class="documentation-stage-head"><h4>Foto sesudah</h4><span><?php echo e($sesudahList->count()); ?> foto</span></div>
        <div class="attachment-gallery">
          <?php if($sesudahList->isNotEmpty()): ?>
            <?php $__currentLoopData = $sesudahList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <figure><a class="documentation-image-link" href="<?php echo e($item['url']); ?>" target="_blank" rel="noopener"><?php if (isset($component)) { $__componentOriginal4254641d5d0fbef166b066463017de28 = $component; } ?>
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
<?php endif; ?></a><figcaption><?php echo e($item['nama']); ?></figcaption></figure>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <?php else: ?>
            <div class="documentation-empty"><svg class="i"><use href="#i-image"/></svg><strong>Belum ada foto sesudah</strong></div>
          <?php endif; ?>
        </div>
      </section>
    </div>
  </section>
  <section class="card role-timeline-card"><h2>Riwayat penanganan</h2><div class="role-timeline"><?php $__empty_1 = true; $__currentLoopData = $pengaduan->history->sortBy('created_at'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><article><span class="role-timeline-dot"></span><div><b><?php echo e($item->aktivitas); ?></b><small><?php echo e($item->created_at?->format('d/m/Y H:i')); ?></small><p><?php echo e($item->keterangan ?: '-'); ?></p></div></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="empty"><b>Belum ada riwayat</b></div><?php endif; ?></div></section>
  <div class="role-actions"><a class="btn out" href="<?php echo e(route('petugas.pengaduan.daftar')); ?>">Kembali</a><?php if($pengaduan->conversation): ?><a class="btn" href="<?php echo e(route('chat.show',$pengaduan->conversation)); ?>">Buka percakapan</a><?php endif; ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\petugas\rincian-pengaduan.blade.php ENDPATH**/ ?>