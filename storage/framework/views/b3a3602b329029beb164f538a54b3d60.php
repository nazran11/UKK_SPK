<?php $__env->startSection('title', 'Semua Pengaduan'); ?><?php $__env->startSection('role', 'admin'); ?><?php $__env->startSection('role_label', 'Admin'); ?><?php $__env->startSection('crumb', 'Pengaduan / Semua Pengaduan'); ?><?php $__env->startSection('name', 'Admin Sekolah'); ?>
<?php $__env->startSection('content'); ?>
  <div class="ph">
    <div>
      <h1>Semua pengaduan</h1>
      <p>Cari, tinjau, dan tugaskan pengaduan dari siswa.</p>
    </div><button class="btn" data-open="m-add">Tambah pengaduan</button>
  </div>
  <div class="card">
    <div class="tools"><input class="in" placeholder="Cari judul atau lokasi" data-filter="tbl" aria-label="Cari"><select
        class="in" aria-label="Filter status" data-status="tbl">
        <option value="">Semua status</option>
        <option>Baru</option>
        <option>Diproses</option>
        <option>Selesai</option>
      </select></div>
    <div class="tw">
      <table id="tbl">
        <thead>
          <tr>
            <th>Judul</th>
            <th>Lokasi</th>
            <th>Siswa</th>
            <th>Status</th>
            <th style="width:60px"></th>
          </tr>
        </thead>
        <tbody>
          <?php $__currentLoopData = [['AC tidak dingin', 'Lab Komputer', 'Ani', 'b', 'Baru'], ['Keran bocor', 'Toilet lantai 2', 'Budi', 'w', 'Diproses'], ['Kursi patah', 'XI RPL 1', 'Citra', 'o', 'Selesai'], ['Lampu mati', 'Perpustakaan', 'Dimas', 'w', 'Diproses']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td><b><?php echo e($r[0]); ?></b></td>
              <td><?php echo e($r[1]); ?></td>
              <td><?php echo e($r[2]); ?></td>
              <td><span class="badge <?php echo e($r[3]); ?>"><?php echo e($r[4]); ?></span></td>
              <td>
                <div class="dd"><button class="btn out sm" data-dd aria-label="Aksi">Aksi</button>
                  <div class="mn"><button data-open="m-add">Detail</button><button data-open="m-add">Edit</button><button
                      class="rd" data-open="m-del">Hapus</button></div>
                </div>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </div>
    <div class="empty" id="empty" style="display:none"><b>Tidak ada pengaduan yang cocok</b>Ubah kata kunci atau filter.
    </div>
    <div class="pgn"><span>Menampilkan 1 sampai 4 dari 128</span>
      <div><button>&lsaquo;</button><button
          class="cur">1</button><button>2</button><button>3</button><button>&rsaquo;</button></div>
    </div>
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('modals'); ?>
  <div class="ov" id="m-add" role="dialog" aria-modal="true" aria-labelledby="t1">
    <div class="md">
      <h3 id="t1">Tambah pengaduan</h3>
      <p>Isi data kerusakan dengan jelas.</p>
      <form data-demo novalidate>
        <div class="field"><label for="j">Judul</label><input class="in" id="j" required><small>Contoh: Keran bocor di
            toilet.</small><span class="msg">Isi judul pengaduan.</span></div>
        <div class="field"><label for="d">Deskripsi kerusakan</label><textarea class="in" id="d" rows="3"
            required></textarea><span class="msg">Jelaskan kerusakannya.</span></div>
        <div class="ac"><button type="button" class="btn out" data-close>Batal</button><button class="btn"
            type="submit">Simpan</button></div>
      </form>
    </div>
  </div>
  <div class="ov" id="m-del" role="alertdialog" aria-modal="true" aria-labelledby="t2">
    <div class="md">
      <h3 id="t2">Hapus pengaduan ini?</h3>
      <p>Data yang dihapus tidak dapat dikembalikan.</p>
      <div class="ac"><button class="btn out" data-close>Batal</button><button class="btn danger" data-close
          data-toast="Pengaduan dihapus">Hapus</button></div>
    </div>
  </div>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\UKK\UKK_PengaduanSekolah\resources\views\admin\pengaduan.blade.php ENDPATH**/ ?>