<?php $__env->startSection('title', 'Masuk'); ?>

<?php $__env->startSection('form_tag'); ?>
    action="<?php echo e(route('login.process')); ?>" method="POST"
<?php $__env->stopSection(); ?>

<?php $__env->startSection('form'); ?>
    <h1>Masuk ke akun Anda</h1>
    <p>Gunakan username atau email yang diberikan sekolah.</p>
    <div class="field">
        <label for="u">Username atau email</label>
        <div class="iw">
            <svg class="i">
                <use href="#i-user" />
            </svg>

            <input
                class="in"
                id="u"
                name="login"
                value="<?php echo e(old('login')); ?>"
                required
                placeholder="nama@sekolah.sch.id"
                autocomplete="username"
            >
        </div>

        <?php $__errorArgs = ['login'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <span class="msg" style="display: block"><?php echo e($message); ?></span>
        <?php else: ?>
            <span class="msg">Isi username atau email.</span>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="field">
        <label for="p">Kata sandi</label>

        <div class="iw pw">
            <svg class="i">
                <use href="#i-lock" />
            </svg>

            <input
                class="in"
                id="p"
                name="password"
                type="password"
                required
                placeholder="Masukkan kata sandi"
                autocomplete="current-password"
            >

            <button type="button" data-pw="p" aria-controls="p"><svg class="i"><use href="#i-eye" /></svg><span data-pw-text>Tampilkan</span></button>
        </div>

        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <span class="msg" style="display: block"><?php echo e($message); ?></span>
        <?php else: ?>
            <span class="msg">Isi kata sandi.</span>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="row2">
        <label class="chk">
            <input type="checkbox" name="remember" value="1">
            Ingat saya
        </label>

        <a href="<?php echo e(route('password.request')); ?>" class="lnk">
            Lupa kata sandi?
        </a>
    </div>

    <button class="btn block lg" type="submit">
        Masuk
        <svg class="i">
            <use href="#i-arrow" />
        </svg>
    </button>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views/auth/masuk.blade.php ENDPATH**/ ?>