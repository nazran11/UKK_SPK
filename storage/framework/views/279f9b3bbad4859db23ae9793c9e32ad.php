
<?php $__env->startSection('title', 'Data Pengguna'); ?>
<?php $__env->startSection('role', 'admin'); ?>
<?php $__env->startSection('role_label', 'Admin'); ?>
<?php $__env->startSection('crumb', 'Data Master'); ?>
<?php $__env->startSection('name', 'Admin Sekolah'); ?>
<?php $__env->startSection('initial', 'A'); ?>

<?php $__env->startPush('styles'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('css/utama.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="<?php echo e(asset('js/utama.js')); ?>" defer></script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
  <?php if(session('success')): ?>
    <div class="toast-inline"><?php echo e(session('success')); ?></div>
  <?php endif; ?>

  <div class="master-page">
    <div class="ph">
      <div>
        <h1>Data pengguna</h1>
        <p>Kelola akun yang dapat mengakses sistem pengaduan sarana sekolah.</p>
      </div>
      <button class="btn" type="button" data-open="m-user-add">
        <svg class="i"><use href="#i-plus" /></svg>
        Tambah pengguna
      </button>
    </div>

    <?php
      $totalUsers = $stats['total'];
      $activeUsers = $stats['aktif'];
      $adminUsers = $stats['admin'];
      $staffUsers = $stats['petugas'];
      $studentUsers = $stats['siswa'];
    ?>

    <div class="master-kpi">
      <div class="card k">
        <span>Total pengguna</span>
        <b data-master-count="<?php echo e($totalUsers); ?>"><?php echo e($totalUsers); ?></b>
        <em>Seluruh akun terdaftar</em>
      </div>
      <div class="card k">
        <span>Akun aktif</span>
        <b data-master-count="<?php echo e($activeUsers); ?>"><?php echo e($activeUsers); ?></b>
        <em class="text-success">Dapat masuk ke sistem</em>
      </div>
      <div class="card k">
        <span>Admin dan petugas</span>
        <b data-master-count="<?php echo e($adminUsers + $staffUsers); ?>"><?php echo e($adminUsers + $staffUsers); ?></b>
        <em><?php echo e($adminUsers); ?> admin, <?php echo e($staffUsers); ?> petugas</em>
      </div>
      <div class="card k">
        <span>Siswa</span>
        <b data-master-count="<?php echo e($studentUsers); ?>"><?php echo e($studentUsers); ?></b>
        <em>Akun siswa terdaftar</em>
      </div>
    </div>

    <div class="card master-data-card">
      <form class="master-filter-form" method="GET" action="<?php echo e(route('admin.data-pengguna.index')); ?>" data-filter-form>
        <div class="search-field"><input class="in" type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari username, nama, atau email" aria-label="Cari pengguna"></div>
        <select class="in" name="role" aria-label="Filter role">
          <option value="">Semua role</option>
          <option value="admin" <?php if(request('role') === 'admin'): echo 'selected'; endif; ?>>Admin</option>
          <option value="petugas" <?php if(request('role') === 'petugas'): echo 'selected'; endif; ?>>Petugas</option>
          <option value="siswa" <?php if(request('role') === 'siswa'): echo 'selected'; endif; ?>>Siswa</option>
        </select>
        <select class="in" name="status" aria-label="Filter status">
          <option value="">Semua status</option>
          <option value="aktif" <?php if(request('status') === 'aktif'): echo 'selected'; endif; ?>>Aktif</option>
          <option value="nonaktif" <?php if(request('status') === 'nonaktif'): echo 'selected'; endif; ?>>Nonaktif</option>
        </select>
        <select class="in" name="sort" aria-label="Urutkan pengguna">
          <option value="latest" <?php if(request('sort', 'latest') === 'latest'): echo 'selected'; endif; ?>>Terbaru</option>
          <option value="oldest" <?php if(request('sort') === 'oldest'): echo 'selected'; endif; ?>>Terlama</option>
          <option value="name_asc" <?php if(request('sort') === 'name_asc'): echo 'selected'; endif; ?>>Nama A-Z</option>
          <option value="name_desc" <?php if(request('sort') === 'name_desc'): echo 'selected'; endif; ?>>Nama Z-A</option>
        </select>
        <button class="btn out" type="button" data-master-reset="<?php echo e(route('admin.data-pengguna.index')); ?>">Reset</button>
      </form>
      <p class="master-filter-summary">Menampilkan <?php echo e($users->count()); ?> dari <?php echo e($users->total()); ?> pengguna</p>

      <div class="tw">
        <table id="user-table">
          <thead>
            <tr>
              <th>Pengguna</th>
              <th>Email</th>
              <th>Role</th>
              <th>Status</th>
              <th style="width:70px"></th>
            </tr>
          </thead>
          <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <?php
                $initial = strtoupper(substr($user->username, 0, 1));
                $roleLabel = match ($user->role) {
                  'admin' => 'Admin',
                  'petugas' => 'Petugas',
                  'siswa' => 'Siswa',
                  default => ucfirst($user->role),
                };
                $roleClass = match ($user->role) {
                  'admin' => 'i',
                  'petugas' => 'w',
                  'siswa' => 'o',
                  default => '',
                };
              ?>
              <tr data-role="<?php echo e($user->role); ?>" data-status="<?php echo e($user->status); ?>">
                <td>
                  <div class="master-user-cell">
                    <span class="master-user-avatar"><?php if($user->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar)): ?><img src="<?php echo e(route('lampiran.show', ['path' => $user->avatar])); ?>" alt="" data-image-fallback><span class="avatar-fallback" hidden><?php echo e($initial); ?></span><?php else: ?><?php echo e($initial); ?><?php endif; ?></span>
                    <div><b><?php echo e($user->username); ?></b><small><?php echo e($roleLabel); ?></small></div>
                  </div>
                </td>
                <td><?php echo e($user->email); ?></td>
                <td><span class="badge master-role-badge <?php echo e($roleClass); ?>"><?php echo e($roleLabel); ?></span></td>
                <td><span class="badge <?php echo e($user->status === 'aktif' ? 'o' : 'b'); ?>"><?php echo e(ucfirst($user->status)); ?></span></td>
                <td>
                  <div class="master-actions">
                    <button class="master-icon-btn master-view" type="button" data-detail="<?php echo e(json_encode([
                      ['label' => 'Nama lengkap', 'value' => $user->nama ?: '-'],
                      ['label' => 'Username', 'value' => $user->username],
                      ['label' => 'Email', 'value' => $user->email],
                      ['label' => 'Role', 'value' => $roleLabel],
                      ['label' => 'Status', 'value' => ucfirst($user->status)],
                      ['label' => 'Dibuat', 'value' => $user->created_at?->format('d/m/Y H:i') ?: '-'],
                      ['label' => 'Terakhir diperbarui', 'value' => $user->updated_at?->format('d/m/Y H:i') ?: '-'],
                    ])); ?>" data-detail-target="m-user-detail" aria-label="Lihat pengguna <?php echo e($user->username); ?>" title="Detail">
                      <svg class="i"><use href="#i-eye" /></svg>
                    </button>
                    <button class="master-icon-btn master-edit" type="button" data-edit="<?php echo e(json_encode(['nama' => $user->nama, 'username' => $user->username, 'email' => $user->email, 'role' => $user->role, 'status' => $user->status])); ?>" data-edit-url="<?php echo e(route('admin.data-pengguna.update', $user)); ?>" data-edit-target="m-user-edit" aria-label="Edit pengguna <?php echo e($user->username); ?>" title="Edit">
                      <svg class="i"><use href="#i-edit" /></svg>
                    </button>
                    <button class="master-icon-btn master-delete" type="button" data-delete="1" data-delete-url="<?php echo e(route('admin.data-pengguna.destroy', $user)); ?>" data-delete-target="m-user-delete" data-delete-message="Pengguna <?php echo e($user->username); ?> akan dihapus dan tidak dapat digunakan kembali." <?php if(Auth::id() === $user->id_user): echo 'disabled'; endif; ?> aria-label="Hapus pengguna <?php echo e($user->username); ?>" title="Hapus">
                      <svg class="i"><use href="#i-trash" /></svg>
                    </button>
                  </div>
                </td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <tr><td colspan="5"><div class="empty"><b>Belum ada pengguna</b>Tambahkan akun pengguna untuk memulai.</div></td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="master-empty" id="master-empty" style="display:none">
        <b>Tidak ada pengguna yang cocok</b>
        Ubah kata kunci atau filter pencarian.
      </div>

      <?php if($users->hasPages()): ?>
        <div class="master-pagination"><?php echo e($users->onEachSide(1)->links()); ?></div>
      <?php endif; ?>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('modals'); ?>
  <div class="ov" id="m-user-add" role="dialog" aria-modal="true" aria-labelledby="user-add-title">
    <div class="md">
      <h3 id="user-add-title">Tambah pengguna</h3>
      <p>Masukkan data akun baru sesuai role pengguna.</p>
      <form action="<?php echo e(route('admin.data-pengguna.store')); ?>" method="POST" class="master-form-grid">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="_modal" value="<?php echo e(old('_modal')); ?>">
        <?php if($errors->any()): ?><div class="master-validation-summary"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span><?php echo e($error); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php endif; ?>
        <div class="field">
          <label for="new-name">Nama lengkap</label>
          <input class="in" id="new-name" name="nama" value="<?php echo e(old('nama')); ?>" placeholder="Nama pengguna">
        </div>
        <div class="field">
          <label for="new-username">Username</label>
          <input class="in" id="new-username" name="username" value="<?php echo e(old('username')); ?>" required placeholder="Contoh: siswa_utama">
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
          <label for="new-email">Email</label>
          <input class="in" id="new-email" name="email" value="<?php echo e(old('email')); ?>" type="email" required placeholder="nama@smkti-cimahi.sch.id">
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
          <label for="new-password">Password</label>
          <input class="in" id="new-password" name="password" type="password" required minlength="8" placeholder="Minimal 8 karakter">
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
          <label for="new-role">Role</label>
          <select class="in" id="new-role" name="role" required>
            <option value="">Pilih role</option>
            <option value="admin" <?php if(old('role') === 'admin'): echo 'selected'; endif; ?>>Admin</option>
            <option value="petugas" <?php if(old('role') === 'petugas'): echo 'selected'; endif; ?>>Petugas</option>
            <option value="siswa" <?php if(old('role') === 'siswa'): echo 'selected'; endif; ?>>Siswa</option>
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
          <label for="new-status">Status</label>
          <select class="in" id="new-status" name="status" required>
            <option value="aktif" <?php if(old('status', 'aktif') === 'aktif'): echo 'selected'; endif; ?>>Aktif</option>
            <option value="nonaktif" <?php if(old('status') === 'nonaktif'): echo 'selected'; endif; ?>>Nonaktif</option>
          </select>
        </div>
        <div class="ac">
          <button type="button" class="btn out" data-close>Batal</button>
          <button type="submit" class="btn">Simpan pengguna</button>
        </div>
      </form>
    </div>
  </div>

  <div class="ov" id="m-user-detail" role="dialog" aria-modal="true" aria-labelledby="user-detail-title">
    <div class="md">
      <h3 id="user-detail-title">Detail pengguna</h3>
      <p>Informasi lengkap akun pengguna.</p>
      <dl class="master-detail-grid" data-detail-grid></dl>
      <div class="ac"><button type="button" class="btn out" data-close>Tutup</button></div>
    </div>
  </div>

  <div class="ov" id="m-user-edit" role="dialog" aria-modal="true" aria-labelledby="user-edit-title">
    <div class="md">
      <h3 id="user-edit-title">Edit pengguna</h3>
      <p>Perbarui informasi akun. Kosongkan password jika tidak ingin mengubahnya.</p>
      <form method="POST" data-edit-form class="master-form-grid">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="_modal" value="<?php echo e(old('_modal')); ?>">
        <?php if($errors->any()): ?><div class="master-validation-summary"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span><?php echo e($error); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php endif; ?>
        <?php echo method_field('PUT'); ?>
        <div class="field"><label for="edit-user-name">Nama lengkap</label><input class="in" id="edit-user-name" name="nama"></div>
        <div class="field"><label for="edit-user-username">Username</label><input class="in" id="edit-user-username" name="username" required></div>
        <div class="field"><label for="edit-user-email">Email</label><input class="in" id="edit-user-email" name="email" type="email" required></div>
        <div class="field"><label for="edit-user-password">Password baru</label><input class="in" id="edit-user-password" name="password" type="password" minlength="8" placeholder="Kosongkan jika tidak diubah"></div>
        <div class="field"><label for="edit-user-role">Role</label><select class="in" id="edit-user-role" name="role" required><option value="admin">Admin</option><option value="petugas">Petugas</option><option value="siswa">Siswa</option></select></div>
        <div class="field"><label for="edit-user-status">Status</label><select class="in" id="edit-user-status" name="status" required><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select></div>
        <div class="ac"><button type="button" class="btn out" data-close>Batal</button><button type="submit" class="btn">Simpan perubahan</button></div>
      </form>
    </div>
  </div>

  <div class="ov" id="m-user-delete" role="alertdialog" aria-modal="true" aria-labelledby="user-delete-title">
    <div class="md">
      <h3 id="user-delete-title">Hapus pengguna?</h3>
      <p id="user-delete-text" data-delete-text>Akun pengguna akan dihapus dan tidak dapat digunakan kembali.</p>
      <form id="m-user-delete-form" data-delete-form method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>
        <div class="ac">
          <button type="button" class="btn out" data-close>Batal</button>
          <button type="submit" class="btn danger">Hapus pengguna</button>
        </div>
      </form>
    </div>
  </div>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\admin\data\data-pengguna.blade.php ENDPATH**/ ?>