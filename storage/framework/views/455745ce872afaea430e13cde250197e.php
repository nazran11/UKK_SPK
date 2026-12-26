<div class="table-responsive tw">
  <table id="user-table" class="table table-striped table-hover align-middle">
    <thead>
      <tr>
        <th>Pengguna</th>
        <th>Email</th>
        <th>Role</th>
        <th>Status</th>
        <th style="width:130px">Aksi</th>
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
          <td><span class="badge <?php echo e($user->status === 'aktif' ? 'o' : 'b'); ?>" data-user-status-badge><?php echo e(ucfirst($user->status)); ?></span></td>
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
              <?php if($user->status === 'aktif'): ?>
                <button class="master-icon-btn master-status master-status-off" type="button" data-toggle-status="<?php echo e(route('admin.data-pengguna.status', $user)); ?>" data-status="nonaktif" data-status-message="Nonaktifkan akun <?php echo e($user->username); ?>?" aria-label="Nonaktifkan pengguna <?php echo e($user->username); ?>" title="Nonaktifkan akun" <?php if(Auth::id() === $user->id_user): echo 'disabled'; endif; ?>>
                  <svg class="i"><use href="#i-lock" /></svg>
                </button>
              <?php else: ?>
                <button class="master-icon-btn master-status master-status-on" type="button" data-toggle-status="<?php echo e(route('admin.data-pengguna.status', $user)); ?>" data-status="aktif" data-status-message="Aktifkan akun <?php echo e($user->username); ?>?" aria-label="Aktifkan pengguna <?php echo e($user->username); ?>" title="Aktifkan akun">
                  <svg class="i"><use href="#i-check" /></svg>
                </button>
              <?php endif; ?>
              <button class="master-icon-btn master-delete" type="button" data-delete="1" data-delete-url="<?php echo e(route('admin.data-pengguna.destroy', $user)); ?>" data-delete-target="m-user-delete" data-delete-message="Pengguna <?php echo e($user->username); ?> akan dihapus dan tidak dapat digunakan kembali." <?php if(Auth::id() === $user->id_user): echo 'disabled'; endif; ?> aria-label="Hapus pengguna <?php echo e($user->username); ?>" title="Hapus">
                <svg class="i"><use href="#i-trash" /></svg>
              </button>
            </div>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="5"><div class="empty"><b>Tidak ada pengguna yang cocok</b>Ubah kata kunci atau filter pencarian.</div></td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php if($users->hasPages()): ?>
  <div class="master-pagination" data-user-pagination><?php echo e($users->onEachSide(1)->links()); ?></div>
<?php endif; ?>
<?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\admin\data\partials\data-pengguna-table.blade.php ENDPATH**/ ?>