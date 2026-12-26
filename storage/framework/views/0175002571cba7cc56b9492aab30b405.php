
<?php $__env->startSection('title', 'Profil Saya'); ?>
<?php $__env->startSection('role', Auth::user()->role); ?>
<?php $__env->startSection('role_label', ucfirst(Auth::user()->role)); ?>
<?php $__env->startSection('crumb', 'Profil Saya'); ?>
<?php $__env->startSection('name', $profileName); ?>
<?php $__env->startSection('initial', strtoupper(substr($profileName, 0, 1))); ?>
<?php $__env->startPush('styles'); ?><link rel="stylesheet" href="<?php echo e(asset('css/utama.css')); ?>"><?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<div class="master-page profile-page">
  <div class="ph"><div><h1>Profil saya</h1><p>Perbarui nama dan foto profil yang digunakan di seluruh aplikasi.</p></div></div>
  <section class="card profile-card">
    <form action="<?php echo e(route('profil.update')); ?>" method="POST" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <?php echo method_field('PUT'); ?>
      <div class="profile-card-layout">
        <div class="profile-image-column">
          <div class="profile-image-preview">
            <?php if($user->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar)): ?>
              <img src="<?php echo e(route('lampiran.show', ['path' => $user->avatar])); ?>" alt="Foto profil saat ini" data-image-fallback>
              <span class="avatar-fallback" hidden><?php echo e(strtoupper(substr($profileName, 0, 1))); ?></span>
            <?php else: ?>
              <span class="avatar-fallback"><?php echo e(strtoupper(substr($profileName, 0, 1))); ?></span>
            <?php endif; ?>
          </div>
          <label class="profile-upload-button" for="avatar">Pilih foto profil</label>
          <small class="profile-upload-help">JPG, PNG, atau WEBP, maksimal 2 MB.</small>
        </div>
        <div class="profile-form-column">
          <?php if($errors->any()): ?>
            <div class="master-validation-summary"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span><?php echo e($error); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
          <?php endif; ?>
          <div class="field"><label for="nama">Nama lengkap</label><input class="in" id="nama" name="nama" value="<?php echo e(old('nama', $profileName)); ?>" maxlength="255" required><?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="msg" style="display:block"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
          <div class="field"><label>Username</label><input class="in" value="<?php echo e($user->username); ?>" readonly></div>
          <div class="field"><label>Email</label><input class="in" value="<?php echo e($user->email ?: '-'); ?>" readonly></div>
          <div class="field profile-avatar-field"><label for="avatar">Foto profil</label><input class="in" id="avatar" name="avatar" type="file" accept=".jpg,.jpeg,.png,.webp" data-image-preview><?php $__errorArgs = ['avatar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="msg" style="display:block"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
          <div class="ac"><a class="btn out" href="<?php echo e($user->role === 'admin' ? route('admin.dashboard') : ($user->role === 'petugas' ? route('petugas.dashboard') : route('siswa.dashboard'))); ?>">Kembali</a><button class="btn" type="submit">Simpan perubahan</button></div>
        </div>
      </div>
    </form>
  </section>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?><script src="<?php echo e(asset('js/pratinjau-gambar.js')); ?>" defer></script><?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views/profil/ubah.blade.php ENDPATH**/ ?>