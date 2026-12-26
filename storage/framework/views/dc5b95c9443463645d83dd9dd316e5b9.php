<?php $__env->startSection('title', 'Lupa kata sandi'); ?>
<?php $__env->startSection('form_tag'); ?>
    action="<?php echo e(route('password.email')); ?>" method="POST"
<?php $__env->stopSection(); ?>
<?php $__env->startSection('form'); ?>
    <h1>
        Lupa kata sandi?</h1>
    <p>Masukkan email akun Anda. Kami kirim tautan untuk membuat kata sandi baru.</p>
    <div class="field"><label for="e">Email</label>
        <div class="iw"><svg class="i">
                <use href="#i-mail" />
            </svg><input class="in" id="e" name="email" type="email" value="<?php echo e(old('email')); ?>" required
                placeholder="nama@sekolah.sch.id"></div>
        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <span class="msg" style="display:block"><?php echo e($message); ?></span><?php else: ?><span class="msg">Isi alamat
                email.</span>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <button class="btn block lg" type="submit">Kirim instruksi</button>
    <p class="back-link"><a href="<?php echo e(route('login')); ?>" class="lnk">Kembali ke halaman masuk</a></p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\auth\lupa-kata-sandi.blade.php ENDPATH**/ ?>