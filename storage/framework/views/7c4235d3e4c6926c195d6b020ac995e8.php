<?php $__env->startSection('title','Reset kata sandi'); ?>
<?php $__env->startSection('form_tag'); ?>
    action="<?php echo e(route('password.update')); ?>" method="POST"
<?php $__env->stopSection(); ?>
<?php $__env->startSection('form'); ?>
<h1>Buat kata sandi baru</h1><p>Gunakan minimal 8 karakter.</p>
<input type="hidden" name="token" value="<?php echo e($token); ?>">
<div class="field"><label for="reset-email">Email</label><input class="in" id="reset-email" name="email" type="email" value="<?php echo e(old('email', $email)); ?>" required></div>
<div class="field"><label for="p1">Kata sandi baru</label><div class="pw"><input class="in" id="p1" name="password" type="password" required minlength="8" data-meter="m1"><button type="button" data-pw="p1" aria-controls="p1"><svg class="i"><use href="#i-eye" /></svg><span data-pw-text>Tampilkan</span></button></div><div class="meter" id="m1" data-s="0"><i></i><i></i><i></i><i></i></div><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="msg" style="display:block"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
<div class="field"><label for="p2">Konfirmasi kata sandi</label><div class="pw"><input class="in" id="p2" name="password_confirmation" type="password" required minlength="8"><button type="button" data-pw="p2" aria-controls="p2"><svg class="i"><use href="#i-eye" /></svg><span data-pw-text>Tampilkan</span></button></div></div>
<button class="btn block lg" type="submit">Simpan kata sandi</button>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\auth\atur-ulang-kata-sandi.blade.php ENDPATH**/ ?>