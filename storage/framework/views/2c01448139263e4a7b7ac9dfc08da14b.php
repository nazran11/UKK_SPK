
<?php $__env->startSection('title','Detail Pengaduan'); ?><?php $__env->startSection('role','siswa'); ?><?php $__env->startSection('role_label','Siswa'); ?><?php $__env->startSection('crumb','Pengaduan Saya / Detail'); ?><?php $__env->startSection('name',Auth::user()->nama ?: Auth::user()->username); ?><?php $__env->startSection('initial',strtoupper(substr(Auth::user()->username,0,1))); ?>
<?php $__env->startPush('styles'); ?><link rel="stylesheet" href="<?php echo e(asset('css/utama.css')); ?>"><link rel="stylesheet" href="<?php echo e(asset('css/halaman-peran.css')); ?>"><?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<?php
  $aspirasi = $pengaduan->aspirasi;
  $status = $aspirasi->status ?? 'baru';
  $buktiList = $pengaduan->lampiran->map(fn ($item) => ['url' => $item->url_tampilan, 'nama' => $item->nama_file])->filter(fn ($item) => $item['url'])->values();
  if ($buktiList->isEmpty() && $pengaduan->foto_bukti_url) $buktiList->push(['url' => $pengaduan->foto_bukti_url, 'nama' => 'Foto bukti']);
?>
<div class="master-page role-page role-detail">
  <div class="ph"><div><h1><?php echo e($pengaduan->judul ?: 'Detail pengaduan'); ?></h1><p><?php echo e($pengaduan->nomor_pengaduan ?: 'PGD-'.$pengaduan->idPelaporan); ?></p></div><span class="badge <?php echo e($status==='selesai'?'o':($status==='ditolak'?'b':'w')); ?>"><?php echo e(str_replace('_',' ',ucfirst($status))); ?></span></div>
  <div class="role-detail-grid">
    <section class="card role-info-card"><h2>Informasi pengaduan</h2><dl><div><dt>Lokasi</dt><dd><?php echo e($pengaduan->Lokasi); ?></dd></div><div><dt>Kategori</dt><dd><?php echo e($pengaduan->kategori->ket_kategori ?? '-'); ?></dd></div><div><dt>Tanggal</dt><dd><?php echo e($pengaduan->created_at?->format('d/m/Y H:i')); ?></dd></div><div><dt>Petugas</dt><dd><?php echo e($aspirasi->petugas->nama ?? 'Belum ditugaskan'); ?></dd></div></dl></section>
    <section class="card role-info-card"><h2>Deskripsi</h2><p class="role-description"><?php echo e($pengaduan->Ket); ?></p><?php if($buktiList->isNotEmpty()): ?><div class="attachment-gallery"><?php $__currentLoopData = $buktiList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><figure><?php if (isset($component)) { $__componentOriginal4254641d5d0fbef166b066463017de28 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4254641d5d0fbef166b066463017de28 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gambar','data' => ['src' => $item['url'],'alt' => 'Foto bukti pengaduan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gambar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['src' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['url']),'alt' => 'Foto bukti pengaduan']); ?>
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
  <section class="card role-timeline-card"><h2>Riwayat proses</h2><div class="role-timeline"><?php $__empty_1 = true; $__currentLoopData = $pengaduan->history->sortBy('created_at'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><article><span class="role-timeline-dot"></span><div><b><?php echo e($item->aktivitas); ?></b><small><?php echo e($item->created_at?->format('d/m/Y H:i')); ?></small><p><?php echo e($item->keterangan ?: '-'); ?></p></div></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="empty"><b>Belum ada riwayat</b></div><?php endif; ?></div></section>
  <div class="role-actions"><a class="btn out" href="<?php echo e(route('siswa.pengaduan.daftar')); ?>">Kembali</a><?php if($pengaduan->conversation): ?><a class="btn" href="<?php echo e(route('chat.show',$pengaduan->conversation)); ?>">Buka percakapan</a><?php endif; ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\siswa\rincian-pengaduan.blade.php ENDPATH**/ ?>