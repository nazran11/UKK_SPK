
<?php $__env->startSection('title','Percakapan Pengaduan'); ?><?php $__env->startSection('role',Auth::user()->role); ?><?php $__env->startSection('role_label',ucfirst(Auth::user()->role)); ?><?php $__env->startSection('crumb','Percakapan Pengaduan'); ?><?php $__env->startSection('name',Auth::user()->nama ?: Auth::user()->username); ?><?php $__env->startSection('initial',strtoupper(substr(Auth::user()->username,0,1))); ?>
<?php $__env->startPush('styles'); ?><link rel="stylesheet" href="<?php echo e(asset('css/utama.css')); ?>"><link rel="stylesheet" href="<?php echo e(asset('css/percakapan.css')); ?>"><link rel="stylesheet" href="<?php echo e(asset('css/percakapan-responsif.css')); ?>"><?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<div class="chat-page <?php echo e($selected ? 'has-selection' : 'no-selection'); ?>">
  <aside class="chat-sidebar">
    <div class="chat-sidebar-head"><div><h1>Percakapan</h1><p><?php echo e($conversations->count()); ?> pengaduan</p></div><button class="chat-list-close" type="button" data-chat-list-toggle aria-expanded="false">Tutup</button></div>
    <label class="chat-search"><svg class="i" aria-hidden="true"><use href="#i-search" /></svg><input class="in" type="search" id="chat-search" aria-label="Cari percakapan atau nama pengguna" placeholder="Cari percakapan atau nama pengguna..."></label>
    <div class="chat-list">
      <?php $__empty_1 = true; $__currentLoopData = $conversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $conversation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
          $last = $conversation->messages->sortBy('id_message')->last();
          $report = $conversation->report;
          $peerName = Auth::user()->role === 'siswa'
            ? ($report->aspirasi->petugas->user->nama ?? $report->aspirasi->petugas->nama ?? 'Petugas')
            : ($report->siswa->nama ?? 'Siswa');
          $peerUser = Auth::user()->role === 'siswa' ? $report->aspirasi->petugas->user : $report->siswa->user;
          $unread = Auth::user()->role === 'admin' ? 0 : $conversation->messages->where('id_user', '!=', Auth::id())->whereNull('dibaca_at')->count();
        ?>
        <a class="chat-item <?php echo e($selected && $selected->id_conversation==$conversation->id_conversation?'active':''); ?>" href="<?php echo e(route('chat.show',$conversation)); ?>" data-chat-search="<?php echo e(strtolower(($report->nomor_pengaduan ?: '').' '.$peerName.' '.($report->siswa->nama ?? '').' '.($report->Lokasi ?: ''))); ?>">
          <span class="chat-avatar"><?php if($peerUser?->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($peerUser->avatar)): ?><img src="<?php echo e(route('lampiran.show', ['path' => $peerUser->avatar])); ?>" alt="" data-image-fallback><span class="avatar-fallback" hidden><?php echo e(strtoupper(substr($peerName,0,1))); ?></span><?php else: ?><?php echo e(strtoupper(substr($peerName,0,1))); ?><?php endif; ?></span>
          <span class="chat-item-copy"><b><?php echo e($peerName); ?></b><small class="chat-item-number"><?php echo e($report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan); ?></small><small><?php echo e($last->pesan ?? 'Belum ada pesan'); ?></small></span>
          <span class="chat-item-meta"><small><?php echo e($last?->created_at?->format('H:i')); ?></small><?php if($unread): ?><b class="chat-unread"><?php echo e($unread); ?></b><?php endif; ?></span>
        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="chat-empty"><svg class="i" aria-hidden="true"><use href="#i-chat" /></svg><b>Belum ada percakapan</b><span>Percakapan pengaduan yang tersedia akan muncul di sini.</span></div>
      <?php endif; ?>
    </div>
  </aside>

  <section class="chat-main">
    <?php if($selected): ?>
      <?php $report=$selected->report; $aspirasi=$report->aspirasi; ?>
      <header class="chat-header">
        <?php
          $peerName = Auth::user()->role === 'siswa'
            ? ($aspirasi->petugas->user->nama ?? $aspirasi->petugas->nama ?? 'Petugas')
            : ($report->siswa->nama ?? 'Siswa');
          $peerUser = Auth::user()->role === 'siswa' ? $aspirasi->petugas->user : $report->siswa->user;
          $peerRole = Auth::user()->role === 'admin'
            ? 'Pemantauan admin · siswa dan petugas'
            : (Auth::user()->role === 'siswa' ? 'Petugas' : 'Siswa');
        ?>
        <button class="chat-list-toggle" type="button" data-chat-list-toggle aria-expanded="false">Daftar</button>
        <span class="chat-avatar"><?php if($peerUser?->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($peerUser->avatar)): ?><img src="<?php echo e(route('lampiran.show', ['path' => $peerUser->avatar])); ?>" alt="" data-image-fallback><span class="avatar-fallback" hidden><?php echo e(strtoupper(substr($peerName,0,1))); ?></span><?php else: ?><?php echo e(strtoupper(substr($peerName,0,1))); ?><?php endif; ?></span>
        <div class="chat-peer-copy"><b><?php echo e($peerName); ?></b><small><?php echo e($peerRole); ?> · <?php echo e($report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan); ?> · <?php echo e(str_replace('_',' ',ucfirst($aspirasi->status ?? 'baru'))); ?></small></div>
        <a class="chat-details" href="<?php echo e(Auth::user()->role === 'admin' ? route('admin.pengaduan.show', $report) : (Auth::user()->role === 'siswa' ? route('siswa.pengaduan.show', $report) : route('petugas.pengaduan.show', $report))); ?>" aria-label="Lihat detail pengaduan" title="Detail pengaduan"><svg class="i" aria-hidden="true"><use href="#i-file" /></svg><span>Detail</span></a>
      </header>
      <div class="chat-messages" id="chat-messages" data-conversation="<?php echo e($selected->id_conversation); ?>" data-user="<?php echo e(Auth::id()); ?>" aria-live="polite" aria-relevant="additions text"></div>
      <?php if(Auth::user()->role !== 'admin'): ?>
        <form class="chat-input" id="chat-form">
          <?php echo csrf_field(); ?>
          <textarea id="chat-text" rows="1" maxlength="2000" placeholder="Ketik pesan..."></textarea>
          <button type="submit" class="chat-send" aria-label="Kirim pesan"><svg class="i"><use href="#i-arrow"/></svg></button>
        </form>
      <?php else: ?>
        <div class="chat-readonly">Mode pemantauan · Admin tidak dapat mengirim pesan</div>
      <?php endif; ?>
    <?php else: ?>
      <div class="chat-placeholder"><span class="chat-empty-icon"><svg class="i" aria-hidden="true"><use href="#i-chat" /></svg></span><b>Mulai Percakapan</b><span>Pilih percakapan dari daftar untuk membaca atau mengirim pesan.</span></div>
    <?php endif; ?>
  </section>
</div>
<script src="<?php echo e(asset('js/percakapan.js')); ?>" defer></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\transaksi\percakapan.blade.php ENDPATH**/ ?>