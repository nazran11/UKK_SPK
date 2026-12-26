
<?php $__env->startSection('title', 'Kategori Sarana'); ?><?php $__env->startSection('role', 'admin'); ?><?php $__env->startSection('role_label', 'Admin'); ?><?php $__env->startSection('crumb', 'Data
Master / Kategori Sarana'); ?><?php $__env->startSection('name', 'Admin Sekolah'); ?><?php $__env->startSection('initial', 'A'); ?>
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
                <h1>Kategori sarana</h1>
                <p>Kelola kategori untuk pengelompokan fasilitas sekolah.</p>
            </div><button class="btn btn-primary" type="button" data-open="m-kategori-add"><svg class="i">
                    <use href="#i-plus" />
                </svg>Tambah kategori</button>
        </div>
        <div class="card master-data-card">
            <form class="master-filter-form master-filter-four" method="GET" action="<?php echo e(route('admin.kategori-sarana.index')); ?>"
                data-filter-form data-live-table-form data-live-results="[data-category-results]">
                <div class="search-field"><label class="form-label" for="kategori-search">Pencarian kategori</label><input id="kategori-search" class="in form-control" type="search" name="q"
                        value="<?php echo e(request('q')); ?>" placeholder="Cari kode atau nama kategori"></div><div class="field"><label class="form-label" for="kategori-status">Filter berdasarkan status</label><select
                    id="kategori-status" class="in form-select" name="status" aria-label="Filter status kategori">
                    <option value="">Semua status</option>
                    <option value="aktif" <?php if(request('status') === 'aktif'): echo 'selected'; endif; ?>>Aktif</option>
                    <option value="nonaktif" <?php if(request('status') === 'nonaktif'): echo 'selected'; endif; ?>>Nonaktif</option>
                </select></div><div class="field"><label class="form-label" for="kategori-sort">Urutkan berdasarkan</label><select id="kategori-sort" class="in form-select" name="sort">
                    <option value="name_asc" <?php if(request('sort', 'name_asc') === 'name_asc'): echo 'selected'; endif; ?>>Nama A-Z</option>
                    <option value="name_desc" <?php if(request('sort') === 'name_desc'): echo 'selected'; endif; ?>>Nama Z-A</option>
                    <option value="latest" <?php if(request('sort') === 'latest'): echo 'selected'; endif; ?>>Terbaru</option>
                    <option value="oldest" <?php if(request('sort') === 'oldest'): echo 'selected'; endif; ?>>Terlama</option>
                </select></div><div class="field master-filter-reset"><label class="form-label" aria-hidden="true">&nbsp;</label><button class="btn btn-outline-secondary out" type="button"
                    data-master-reset="<?php echo e(route('admin.kategori-sarana.index')); ?>">Reset</button>
                </div>
            </form>
            <div data-category-results>
            <p class="master-filter-summary">Menampilkan <?php echo e($kategori->count()); ?> dari <?php echo e($kategori->total()); ?> kategori</p>
            <div class="table-responsive tw">
                <table class="table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama kategori</th>
                            <th>Deskripsi</th>
                            <th>Sarana</th>
                            <th>Status</th>
                            <th style="width:116px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($kategori->firstItem() + $i); ?></td>
                                <td><b><?php echo e($row->kode_kategori ?? '-'); ?></b></td>
                                <td><?php echo e($row->ket_kategori); ?></td>
                                <td><?php echo e($row->deskripsi ?? '-'); ?></td>
                                <td><?php echo e($row->sarana_count); ?></td>
                                <td><span
                                        class="badge <?php echo e($row->status === 'aktif' ? 'o' : 'b'); ?>"><?php echo e(ucfirst($row->status)); ?></span>
                                </td>
                                <td>
                                    <div class="master-actions"><button class="master-icon-btn master-view" type="button"
                                            data-detail="<?php echo e(json_encode([['label' => 'Kode kategori', 'value' => $row->kode_kategori ?: '-'], ['label' => 'Nama kategori', 'value' => $row->ket_kategori], ['label' => 'Deskripsi', 'value' => $row->deskripsi ?: '-'], ['label' => 'Status', 'value' => ucfirst($row->status)], ['label' => 'Jumlah sarana', 'value' => $row->sarana_count]])); ?>"
                                            data-detail-target="m-kategori-detail" title="Detail"><svg class="i">
                                                <use href="#i-eye" />
                                            </svg></button><button class="master-icon-btn master-edit" type="button"
                                            data-edit="<?php echo e(json_encode(['kode_kategori' => $row->kode_kategori, 'ket_kategori' => $row->ket_kategori, 'deskripsi' => $row->deskripsi, 'status' => $row->status])); ?>"
                                            data-edit-url="<?php echo e(route('admin.kategori-sarana.update', $row)); ?>"
                                            data-edit-target="m-kategori-edit" title="Edit"><svg class="i">
                                                <use href="#i-edit" />
                                            </svg></button><button class="master-icon-btn master-delete" type="button"
                                            data-delete="1"
                                            data-delete-url="<?php echo e(route('admin.kategori-sarana.destroy', $row)); ?>"
                                            data-delete-target="m-kategori-delete"
                                            data-delete-message="Kategori <?php echo e($row->ket_kategori); ?> akan dihapus. Tidak dapat dihapus jika masih digunakan oleh sarana."
                                            title="Hapus"><svg class="i">
                                                <use href="#i-trash" />
                                            </svg></button></div>
                                </td>
                        </tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr>
                                <td colspan="7">
                                    <div class="empty"><b>Belum ada kategori</b>Tambahkan kategori untuk memulai.</div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if($kategori->hasPages()): ?>
                <div class="master-pagination"><?php echo e($kategori->withQueryString()->links()); ?></div>
            <?php endif; ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('modals'); ?>
    <div class="modal fade" id="m-kategori-detail" tabindex="-1" aria-labelledby="m-kategori-detail-title"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="m-kategori-detail-title">Detail kategori</h5><button type="button"
                        class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <dl class="master-detail-grid" data-detail-grid></dl>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary out"
                        data-bs-dismiss="modal">Tutup</button></div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="m-kategori-add" tabindex="-1" aria-labelledby="m-kategori-add-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="m-kategori-add-title">Tambah kategori</h5><button type="button"
                        class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form action="<?php echo e(route('admin.kategori-sarana.store')); ?>" method="POST"><?php echo csrf_field(); ?><input type="hidden"
                        name="_modal" value="<?php echo e(old('_modal')); ?>">
                    <div class="modal-body">
                        <div class="row g-3">
                            <?php if($errors->any()): ?>
                                <div class="col-12">
                                    <div class="alert alert-danger mb-0">
                                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div><?php echo e($error); ?></div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="col-md-6"><label class="form-label">Kode kategori</label><input
                                    class="in form-control" name="kode_kategori" value="<?php echo e(old('kode_kategori')); ?>">
                            </div>
                            <div class="col-md-6"><label class="form-label">Nama kategori</label><input
                                    class="in form-control" name="ket_kategori" value="<?php echo e(old('ket_kategori')); ?>"
                                    required></div>
                            <div class="col-12"><label class="form-label">Deskripsi</label>
                                <textarea class="in form-control" name="deskripsi" rows="3"><?php echo e(old('deskripsi')); ?></textarea>
                            </div>
                            <div class="col-md-6"><label class="form-label">Status</label><select class="in form-select"
                                    name="status">
                                    <option value="aktif" <?php if(old('status', 'aktif') === 'aktif'): echo 'selected'; endif; ?>>Aktif</option>
                                    <option value="nonaktif" <?php if(old('status') === 'nonaktif'): echo 'selected'; endif; ?>>Nonaktif</option>
                                </select></div>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-secondary out"
                            data-bs-dismiss="modal">Batal</button><button class="btn btn-primary" type="submit">Simpan
                            kategori</button></div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="m-kategori-edit" tabindex="-1" aria-labelledby="m-kategori-edit-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="m-kategori-edit-title">Edit kategori</h5><button type="button"
                        class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form method="POST" data-edit-form><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?><input type="hidden" name="_modal" value="<?php echo e(old('_modal')); ?>">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label">Kode kategori</label><input class="in form-control" name="kode_kategori"></div>
                            <div class="col-md-6"><label class="form-label">Nama kategori</label><input class="in form-control" name="ket_kategori" required></div>
                            <div class="col-12"><label class="form-label">Deskripsi</label><textarea class="in form-control" name="deskripsi" rows="3"></textarea></div>
                            <div class="col-md-6"><label class="form-label">Status</label><select class="in form-select" name="status"><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select></div>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-secondary out" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary" type="submit">Simpan perubahan</button></div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="m-kategori-delete" tabindex="-1" aria-labelledby="m-kategori-delete-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title" id="m-kategori-delete-title">Hapus kategori?</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
                <form method="POST" data-delete-form><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <div class="modal-body"><p class="mb-0" data-delete-text>Tindakan ini tidak dapat dibatalkan.</p></div>
                    <div class="modal-footer"><button type="button" class="btn btn-secondary out" data-bs-dismiss="modal">Batal</button><button class="btn btn-danger danger" type="submit">Hapus kategori</button></div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views/admin/data/data-kategori-sarana.blade.php ENDPATH**/ ?>