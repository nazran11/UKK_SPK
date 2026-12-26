
<?php $__env->startSection('title', 'Edit Pengguna'); ?>
<?php $__env->startSection('role', 'admin'); ?>
<?php $__env->startSection('role_label', 'Admin'); ?>
<?php $__env->startSection('crumb', 'Data Master / Edit Pengguna'); ?>
<?php $__env->startSection('name', 'Admin Sekolah'); ?>
<?php $__env->startSection('initial', 'A'); ?>

<?php $__env->startPush('styles'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('css/utama.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
  <div class="master-page">
    <div class="ph">
      <div>
        <h1>Edit pengguna</h1>
        <p>Perbarui data akun <b><?php echo e($pengguna->username); ?></b>.</p>
      </div>
      <a class="btn out" href="<?php echo e(route('admin.data-pengguna.index')); ?>">Kembali</a>
    </div>

    <div class="card master-edit-card">
      <form action="<?php echo e(route('admin.data-pengguna.update', $pengguna)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="field">
          <label for="username">Username</label>
          <input class="in" id="username" name="username" value="<?php echo e(old('username', $pengguna->username)); ?>" required>
          <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="msg" style="display:block"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
          <label for="email">Email</label>
          <input class="in" id="email" name="email" type="email" value="<?php echo e(old('email', $pengguna->email)); ?>" required>
          <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="msg" style="display:block"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
          <label for="password">Password baru</label>
          <input class="in" id="password" name="password" type="password" minlength="8" placeholder="Kosongkan jika tidak ingin mengubah">
          <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="msg" style="display:block"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
          <label for="role">Role</label>
          <select class="in" id="role" name="role" required>
            <option value="admin" <?php if(old('role', $pengguna->role) === 'admin'): echo 'selected'; endif; ?>>Admin</option>
            <option value="petugas" <?php if(old('role', $pengguna->role) === 'petugas'): echo 'selected'; endif; ?>>Petugas</option>
            <option value="siswa" <?php if(old('role', $pengguna->role) === 'siswa'): echo 'selected'; endif; ?>>Siswa</option>
          </select>
          <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="msg" style="display:block"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
          <label for="status">Status</label>
          <select class="in" id="status" name="status" required>
            <option value="aktif" <?php if(old('status', $pengguna->status) === 'aktif'): echo 'selected'; endif; ?>>Aktif</option>
            <option value="nonaktif" <?php if(old('status', $pengguna->status) === 'nonaktif'): echo 'selected'; endif; ?>>Nonaktif</option>
          </select>
          <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="msg" style="display:block"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="ac">
          <a class="btn out" href="<?php echo e(route('admin.data-pengguna.index')); ?>">Batal</a>
          <button type="submit" class="btn">Simpan perubahan</button>
        </div>
      </form>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\admin\data\data-pengguna-edit.blade.php ENDPATH**/ ?>