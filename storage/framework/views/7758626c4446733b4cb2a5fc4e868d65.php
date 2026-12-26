
<?php $__env->startSection('title', 'Data Petugas'); ?><?php $__env->startSection('role', 'admin'); ?><?php $__env->startSection('role_label', 'Admin'); ?><?php $__env->startSection('crumb',
'Data Master
/ Data Petugas'); ?><?php $__env->startSection('name', 'Admin Sekolah'); ?><?php $__env->startSection('initial', 'A'); ?>
<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/utama.css')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startPush('scripts'); ?>
    <script src="<?php echo e(asset('js/utama.js')); ?>" defer></script>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
    <div class="master-page">
        <div class="ph">
            <div>
                <h1>Data petugas</h1>
                <p>Kelola profil petugas dan akun role petugas.</p>
            </div><button class="btn btn-primary" type="button" data-open="m-petugas-add"><svg class="i">
                    <use href="#i-plus" />
                </svg>Tambah petugas</button>
        </div>
        <div class="master-kpi">
            <div class="card k"><span>Total petugas</span><b
                    data-master-count="<?php echo e($petugas->total()); ?>"><?php echo e($petugas->total()); ?></b><em>Data petugas terdaftar</em>
            </div>
        </div>
        <div class="card master-data-card">
            <form class="master-filter-form master-filter-five" method="GET"
                action="<?php echo e(route('admin.data-petugas.index')); ?>" data-filter-form data-live-table-form
                data-live-results="[data-petugas-results]">
                <div class="search-field"><label class="form-label" for="petugas-search">Pencarian petugas</label><input
                        id="petugas-search" class="in form-control" type="search" name="q"
                        value="<?php echo e(request('q')); ?>" placeholder="Cari nama atau username"></div>
                <div class="field"><label class="form-label" for="petugas-status">Filter berdasarkan status
                        akun</label><select id="petugas-status" class="in form-select" name="status">
                        <option value="">Semua status</option>
                        <option value="aktif" <?php if(request('status') === 'aktif'): echo 'selected'; endif; ?>>Aktif</option>
                        <option value="nonaktif" <?php if(request('status') === 'nonaktif'): echo 'selected'; endif; ?>>Nonaktif</option>
                    </select></div>
                <div class="field"><label class="form-label" for="petugas-hak">Filter berdasarkan jabatan</label><select
                        id="petugas-hak" class="in form-select" name="hak">
                        <option value="">Semua jabatan</option>
                        <?php $__currentLoopData = $hakOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hak): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($hak); ?>" <?php if(request('hak') == $hak): echo 'selected'; endif; ?>><?php echo e($hak); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="field"><label class="form-label" for="petugas-sort">Urutkan berdasarkan</label><select
                        id="petugas-sort" class="in form-select" name="sort">
                        <option value="name_asc" <?php if(request('sort', 'name_asc') === 'name_asc'): echo 'selected'; endif; ?>>Nama A-Z</option>
                        <option value="name_desc" <?php if(request('sort') === 'name_desc'): echo 'selected'; endif; ?>>Nama Z-A</option>
                        <option value="latest" <?php if(request('sort') === 'latest'): echo 'selected'; endif; ?>>Akun terbaru</option>
                        <option value="oldest" <?php if(request('sort') === 'oldest'): echo 'selected'; endif; ?>>Akun terlama</option>
                    </select></div>
                <div class="field master-filter-reset"><label class="form-label" aria-hidden="true">&nbsp;</label><button
                        class="btn btn-outline-secondary out" type="button"
                        data-master-reset="<?php echo e(route('admin.data-petugas.index')); ?>">Reset</button></div>
            </form>
            <div data-petugas-results>
                <p class="master-filter-summary">Menampilkan <?php echo e($petugas->count()); ?> dari <?php echo e($petugas->total()); ?> petugas
                </p>
                <div class="table-responsive tw">
                    <table class="table table-striped table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Hak/Jabatan</th>
                                <th>Status</th>
                                <th style="width:116px"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $petugas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($petugas->firstItem() + $i); ?></td>
                                    <td><b><?php echo e($row->nama); ?></b></td>
                                    <td><?php echo e($row->username); ?></td>
                                    <td><?php echo e($row->user->email ?? '-'); ?></td>
                                    <td><?php echo e($row->telepon ?? '-'); ?></td>
                                    <td><?php echo e($row->hak ?? '-'); ?></td>
                                    <td><span
                                            class="badge <?php echo e(($row->status ?? ($row->user->status ?? 'aktif')) === 'aktif' ? 'o' : 'b'); ?>"><?php echo e(ucfirst($row->status ?? ($row->user->status ?? 'Aktif'))); ?></span>
                                    </td>
                                    <td>
                                        <div class="master-actions">
                                            <button class="master-icon-btn master-view" type="button"
                                                data-detail="<?php echo e(json_encode([['label' => 'ID Petugas', 'value' => $row->idpetugas], ['label' => 'Nama', 'value' => $row->nama], ['label' => 'Username', 'value' => $row->username], ['label' => 'Email', 'value' => $row->user->email ?? '-'], ['label' => 'Telepon', 'value' => $row->telepon ?: '-'], ['label' => 'Hak/Jabatan', 'value' => $row->hak ?: '-'], ['label' => 'Status', 'value' => ucfirst($row->status ?? ($row->user->status ?? 'aktif'))]])); ?>"
                                                data-detail-target="m-petugas-detail" title="Detail"><svg class="i">
                                                    <use href="#i-eye" />
                                                </svg></button>
                                            <button class="master-icon-btn master-edit" type="button"
                                                data-edit="<?php echo e(json_encode(['nama' => $row->nama, 'username' => $row->username, 'email' => $row->user->email, 'telepon' => $row->telepon, 'hak' => $row->hak, 'status' => $row->status])); ?>"
                                                data-edit-url="<?php echo e(route('admin.data-petugas.update', $row)); ?>"
                                                data-edit-target="m-petugas-edit" title="Edit"><svg class="i">
                                                    <use href="#i-edit" />
                                                </svg></button>
                                            <button class="master-icon-btn master-delete" type="button" data-delete="1"
                                                data-delete-url="<?php echo e(route('admin.data-petugas.destroy', $row)); ?>"
                                                data-delete-target="m-petugas-delete"
                                                data-delete-message="Petugas <?php echo e($row->nama); ?> beserta akun terkait akan dihapus."
                                                title="Hapus"><svg class="i">
                                                    <use href="#i-trash" />
                                                </svg></button>
                                        </div>
                                    </td>
                            </tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr>
                                    <td colspan="8">
                                        <div class="empty"><b>Belum ada petugas</b>Tambahkan petugas untuk memulai.</div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if($petugas->hasPages()): ?>
                    <div class="master-pagination"><?php echo e($petugas->withQueryString()->links()); ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('modals'); ?>
    <div class="ov" id="m-petugas-detail" role="dialog">
        <div class="md">
            <h3>Detail petugas</h3>
            <dl class="master-detail-grid" data-detail-grid></dl>
            <div class="ac"><button type="button" class="btn out" data-close>Tutup</button></div>
        </div>
    </div>
    <div class="ov" id="m-petugas-add" role="dialog">
        <div class="md">
            <h3>Tambah petugas</h3>
            <form action="<?php echo e(route('admin.data-petugas.store')); ?>" method="POST" class="master-form-grid"><?php echo csrf_field(); ?><input
                    type="hidden" name="_modal" value="<?php echo e(old('_modal')); ?>">
                <?php if($errors->any()): ?>
                    <div class="master-validation-summary">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span><?php echo e($error); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
                <div class="field"><label>Nama</label><input class="in" name="nama" value="<?php echo e(old('nama')); ?>"
                        required></div>
                <div class="field"><label>Username</label><input class="in" name="username"
                        value="<?php echo e(old('username')); ?>" required></div>
                <div class="field"><label>Email</label><input class="in" name="email"
                        value="<?php echo e(old('email')); ?>" type="email" required></div>
                <div class="field"><label>Password</label><input class="in" name="password" type="password"
                        minlength="8" required></div>
                <div class="field"><label>Telepon</label><input class="in" name="telepon"
                        value="<?php echo e(old('telepon')); ?>"></div>
                <div class="field"><label>Jabatan/Hak</label><input class="in" name="hak"
                        value="<?php echo e(old('hak')); ?>"></div>
                <div class="field"><label>Status</label><select class="in" name="status">
                        <option value="aktif" <?php if(old('status', 'aktif') === 'aktif'): echo 'selected'; endif; ?>>Aktif</option>
                        <option value="nonaktif" <?php if(old('status') === 'nonaktif'): echo 'selected'; endif; ?>>Nonaktif</option>
                    </select></div>
                <div class="ac"><button type="button" class="btn out" data-close>Batal</button><button
                        class="btn" type="submit">Simpan petugas</button></div>
            </form>
        </div>
    </div>
    <div class="ov" id="m-petugas-edit" role="dialog">
        <div class="md">
            <h3>Edit petugas</h3>
            <form method="POST" data-edit-form class="master-form-grid"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?><input type="hidden"
                    name="_modal" value="<?php echo e(old('_modal')); ?>">
                <div class="field"><label>Nama</label><input class="in" name="nama" required></div>
                <div class="field"><label>Username</label><input class="in" name="username" required></div>
                <div class="field"><label>Email</label><input class="in" name="email" type="email" required>
                </div>
                <div class="field"><label>Password baru</label><input class="in" name="password" type="password"
                        minlength="8" placeholder="Kosongkan jika tidak diubah"></div>
                <div class="field"><label>Telepon</label><input class="in" name="telepon"></div>
                <div class="field"><label>Jabatan/Hak</label><input class="in" name="hak"></div>
                <div class="field"><label>Status</label><select class="in" name="status">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select></div>
                <div class="ac"><button type="button" class="btn out" data-close>Batal</button><button
                        class="btn" type="submit">Simpan perubahan</button></div>
            </form>
        </div>
    </div>
    <div class="ov" id="m-petugas-delete" role="alertdialog">
        <div class="md">
            <h3>Hapus petugas?</h3>
            <p data-delete-text>Tindakan ini tidak dapat dibatalkan.</p>
            <form method="POST" data-delete-form><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><div class="ac"><button type="button"
                        class="btn out" data-close>Batal</button><button class="btn danger" type="submit">Hapus
                        petugas</button></div>
            </form>
        </div>
    </div>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\admin\data\data-petugas.blade.php ENDPATH**/ ?>