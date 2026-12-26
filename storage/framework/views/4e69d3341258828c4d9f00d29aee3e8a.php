
<?php $__env->startSection('title','Edit Siswa'); ?><?php $__env->startSection('role','petugas'); ?><?php $__env->startSection('role_label','Petugas'); ?><?php $__env->startSection('crumb','Data Sekolah / Edit Siswa'); ?><?php $__env->startSection('name',Auth::user()->nama ?: Auth::user()->username); ?><?php $__env->startSection('initial',strtoupper(substr(Auth::user()->nama ?: Auth::user()->username,0,1))); ?>
<?php $__env->startPush('styles'); ?><link rel="stylesheet" href="<?php echo e(asset('css/utama.css')); ?>"><?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<div class="master-page"><div class="ph"><div><h1>Edit siswa</h1><p>Perbarui profil siswa dan akun relasinya.</p></div><a class="btn out" href="<?php echo e(route('petugas.data-siswa.index')); ?>">Kembali</a></div>
<div class="card master-edit-card"><form action="<?php echo e(route('petugas.data-siswa.update',$siswa)); ?>" method="POST"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
<div class="field"><label>NIS</label><input class="in" name="nis" value="<?php echo e(old('nis',$siswa->nis)); ?>" readonly><?php $__errorArgs = ['nis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="msg" style="display:block"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
<div class="field"><label>Nama</label><input class="in" name="nama" value="<?php echo e(old('nama',$siswa->nama)); ?>" required></div>
<div class="field"><label>Email akun</label><input class="in" name="email" type="email" value="<?php echo e(old('email',optional($siswa->user)->email)); ?>" required></div>
<div class="field"><label>Username akun</label><input class="in" name="username" value="<?php echo e(old('username',optional($siswa->user)->username)); ?>" required></div>
<div class="field"><label>Password baru</label><input class="in" name="password" type="password" minlength="8" placeholder="Kosongkan jika tidak ingin mengubah"></div>
<div class="field"><label>Kelas</label><input class="in" name="kelas" value="<?php echo e(old('kelas',$siswa->kelas)); ?>"></div><div class="field"><label>Telepon</label><input class="in" name="telepon" value="<?php echo e(old('telepon',$siswa->telepon)); ?>"></div><div class="field"><label>Tanggal lahir</label><input class="in" name="tgllahir" type="date" value="<?php echo e(old('tgllahir',optional($siswa->tgllahir)->format('Y-m-d'))); ?>"></div><div class="field"><label>Status akun</label><select class="in" name="status"><option value="aktif" <?php if(old('status',$siswa->status)==='aktif'): echo 'selected'; endif; ?>>Aktif</option><option value="nonaktif" <?php if(old('status',$siswa->status)==='nonaktif'): echo 'selected'; endif; ?>>Nonaktif</option></select></div>
<div class="ac"><a class="btn out" href="<?php echo e(route('petugas.data-siswa.index')); ?>">Batal</a><button class="btn" type="submit">Simpan perubahan</button></div></form></div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\petugas\data-siswa-edit.blade.php ENDPATH**/ ?>