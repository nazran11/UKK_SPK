@extends('layouts.app')
@section('title', 'Data Pengguna')
@section('role', 'admin')
@section('role_label', 'Admin')
@section('crumb', 'Data Master')
@section('name', 'Admin Sekolah')
@section('initial', 'A')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/utama.css') }}">
@endpush

@push('scripts')
  <script src="{{ asset('js/utama.js') }}" defer></script>
@endpush

@section('content')
  @if (session('success'))
    <div class="toast-inline">{{ session('success') }}</div>
  @endif

  <div class="master-page">
    <div class="ph">
      <div>
        <h1>Data pengguna</h1>
        <p>Kelola akun yang dapat mengakses sistem pengaduan sarana sekolah.</p>
      </div>
      <button class="btn btn-primary" type="button" data-open="m-user-add">
        <svg class="i"><use href="#i-plus" /></svg>
        Tambah pengguna
      </button>
    </div>

    @php
      $totalUsers = $stats['total'];
      $activeUsers = $stats['aktif'];
      $adminUsers = $stats['admin'];
      $staffUsers = $stats['petugas'];
      $studentUsers = $stats['siswa'];
    @endphp

    <div class="master-kpi">
      <div class="card k" data-user-stat="total">
        <span>Total pengguna</span>
        <b data-master-count="{{ $totalUsers }}" data-user-stat-value>{{ $totalUsers }}</b>
        <em>Seluruh akun terdaftar</em>
      </div>
      <div class="card k" data-user-stat="aktif">
        <span>Akun aktif</span>
        <b data-master-count="{{ $activeUsers }}" data-user-stat-value>{{ $activeUsers }}</b>
        <em class="text-success">Dapat masuk ke sistem</em>
      </div>
      <div class="card k">
        <span>Admin dan petugas</span>
        <b data-master-count="{{ $adminUsers + $staffUsers }}">{{ $adminUsers + $staffUsers }}</b>
        <em>{{ $adminUsers }} admin, {{ $staffUsers }} petugas</em>
      </div>
      <div class="card k">
        <span>Siswa</span>
        <b data-master-count="{{ $studentUsers }}">{{ $studentUsers }}</b>
        <em>Akun siswa terdaftar</em>
      </div>
    </div>

    <div class="card master-data-card">
      <form class="master-filter-form user-filter-form" method="GET" action="{{ route('admin.data-pengguna.index') }}" data-filter-form data-user-filter-form>
        <div class="search-field">
          <label class="form-label" for="user-search">Pencarian pengguna</label>
          <input class="in form-control" id="user-search" type="search" name="q" value="{{ request('q') }}" placeholder="Cari username, nama, atau email" aria-label="Cari pengguna">
        </div>
        <div class="field">
          <label class="form-label" for="user-role">Filter berdasarkan role</label>
          <select class="in form-select" id="user-role" name="role" aria-label="Filter role">
            <option value="">Semua role</option>
            <option value="admin" @selected(request('role') === 'admin')>Admin</option>
            <option value="petugas" @selected(request('role') === 'petugas')>Petugas</option>
            <option value="siswa" @selected(request('role') === 'siswa')>Siswa</option>
          </select>
        </div>
        <div class="field">
          <label class="form-label" for="user-status-filter">Filter berdasarkan status akun</label>
          <select class="in form-select" id="user-status-filter" name="status" aria-label="Filter status">
            <option value="">Semua status</option>
            <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
          </select>
        </div>
        <div class="field">
          <label class="form-label" for="user-sort">Urutkan berdasarkan</label>
          <select class="in form-select" id="user-sort" name="sort" aria-label="Urutkan pengguna">
            <option value="latest" @selected(request('sort', 'latest') === 'latest')>Terbaru</option>
            <option value="oldest" @selected(request('sort') === 'oldest')>Terlama</option>
            <option value="name_asc" @selected(request('sort') === 'name_asc')>Nama A-Z</option>
            <option value="name_desc" @selected(request('sort') === 'name_desc')>Nama Z-A</option>
          </select>
        </div>
        <div class="field user-filter-reset">
          <label class="form-label" aria-hidden="true">&nbsp;</label>
          <button class="btn btn-outline-secondary out" type="button" data-master-reset="{{ route('admin.data-pengguna.index') }}">Reset</button>
        </div>
      </form>
      <div class="d-flex align-items-center justify-content-between gap-2" data-user-loading-row>
        <p class="master-filter-summary mb-0" data-user-summary>Menampilkan {{ $users->count() }} dari {{ $users->total() }} pengguna</p>
        <span class="spinner-border spinner-border-sm text-primary d-none" role="status" aria-label="Memuat pengguna" data-user-loading></span>
      </div>
      <div data-user-results>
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
            @forelse ($users as $user)
              @php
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
              @endphp
              <tr data-role="{{ $user->role }}" data-status="{{ $user->status }}">
                <td>
                  <div class="master-user-cell">
                    <span class="master-user-avatar">@if($user->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar))<img src="{{ route('lampiran.show', ['path' => $user->avatar]) }}" alt="" data-image-fallback><span class="avatar-fallback" hidden>{{ $initial }}</span>@else{{ $initial }}@endif</span>
                    <div><b>{{ $user->username }}</b><small>{{ $roleLabel }}</small></div>
                  </div>
                </td>
                <td>{{ $user->email }}</td>
                <td><span class="badge master-role-badge {{ $roleClass }}">{{ $roleLabel }}</span></td>
                <td><span class="badge {{ $user->status === 'aktif' ? 'o' : 'b' }}">{{ ucfirst($user->status) }}</span></td>
                <td>
                  <div class="master-actions">
                    <button class="master-icon-btn master-view" type="button" data-detail="{{ json_encode([
                      ['label' => 'Nama lengkap', 'value' => $user->nama ?: '-'],
                      ['label' => 'Username', 'value' => $user->username],
                      ['label' => 'Email', 'value' => $user->email],
                      ['label' => 'Role', 'value' => $roleLabel],
                      ['label' => 'Status', 'value' => ucfirst($user->status)],
                      ['label' => 'Dibuat', 'value' => $user->created_at?->format('d/m/Y H:i') ?: '-'],
                      ['label' => 'Terakhir diperbarui', 'value' => $user->updated_at?->format('d/m/Y H:i') ?: '-'],
                    ]) }}" data-detail-target="m-user-detail" aria-label="Lihat pengguna {{ $user->username }}" title="Detail">
                      <svg class="i"><use href="#i-eye" /></svg>
                    </button>
                    <button class="master-icon-btn master-edit" type="button" data-edit="{{ json_encode(['nama' => $user->nama, 'username' => $user->username, 'email' => $user->email, 'role' => $user->role, 'status' => $user->status]) }}" data-edit-url="{{ route('admin.data-pengguna.update', $user) }}" data-edit-target="m-user-edit" aria-label="Edit pengguna {{ $user->username }}" title="Edit">
                      <svg class="i"><use href="#i-edit" /></svg>
                    </button>
                    @if ($user->status === 'aktif')
                      <button class="master-icon-btn master-status master-status-off" type="button" data-toggle-status="{{ route('admin.data-pengguna.status', $user) }}" data-status="nonaktif" data-status-message="Nonaktifkan akun {{ $user->username }}?" aria-label="Nonaktifkan pengguna {{ $user->username }}" title="Nonaktifkan akun" @disabled(Auth::id() === $user->id_user)>
                        <svg class="i"><use href="#i-lock" /></svg>
                      </button>
                    @else
                      <button class="master-icon-btn master-status master-status-on" type="button" data-toggle-status="{{ route('admin.data-pengguna.status', $user) }}" data-status="aktif" data-status-message="Aktifkan akun {{ $user->username }}?" aria-label="Aktifkan pengguna {{ $user->username }}" title="Aktifkan akun">
                        <svg class="i"><use href="#i-check" /></svg>
                      </button>
                    @endif
                    <button class="master-icon-btn master-delete" type="button" data-delete="1" data-delete-url="{{ route('admin.data-pengguna.destroy', $user) }}" data-delete-target="m-user-delete" data-delete-message="Pengguna {{ $user->username }} akan dihapus dan tidak dapat digunakan kembali." @disabled(Auth::id() === $user->id_user) aria-label="Hapus pengguna {{ $user->username }}" title="Hapus">
                      <svg class="i"><use href="#i-trash" /></svg>
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="5"><div class="empty"><b>Belum ada pengguna</b>Tambahkan akun pengguna untuk memulai.</div></td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="master-empty" id="master-empty" style="display:none">
        <b>Tidak ada pengguna yang cocok</b>
        Ubah kata kunci atau filter pencarian.
      </div>

      @if ($users->hasPages())
        <div class="master-pagination" data-user-pagination>{{ $users->onEachSide(1)->links() }}</div>
      @endif
      </div>
    </div>
  </div>
@endsection

@push('modals')
  <div class="modal fade" id="m-user-add" tabindex="-1" aria-labelledby="user-add-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <div><h5 class="modal-title" id="user-add-title">Tambah pengguna</h5><div class="text-muted small">Masukkan data akun baru sesuai role pengguna.</div></div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
      <form action="{{ route('admin.data-pengguna.store') }}" method="POST">
        @csrf
        <div class="modal-body">
        <input type="hidden" name="_modal" value="{{ old('_modal') }}">
        @if ($errors->any())<div class="alert alert-danger">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
        <div class="row g-3">
        <div class="col-md-6"><div class="field">
          <label class="form-label" for="new-name">Nama lengkap</label>
          <input class="in form-control" id="new-name" name="nama" value="{{ old('nama') }}" placeholder="Nama pengguna">
        </div></div>
        <div class="col-md-6"><div class="field">
          <label class="form-label" for="new-username">Username</label>
          <input class="in form-control" id="new-username" name="username" value="{{ old('username') }}" required placeholder="Contoh: siswa_utama">
          @error('username')<span class="msg" style="display:block">{{ $message }}</span>@enderror
        </div></div>
        <div class="col-md-6"><div class="field">
          <label class="form-label" for="new-email">Email</label>
          <input class="in form-control" id="new-email" name="email" value="{{ old('email') }}" type="email" required placeholder="nama@smkti-cimahi.sch.id">
          @error('email')<span class="msg" style="display:block">{{ $message }}</span>@enderror
        </div></div>
        <div class="col-md-6"><div class="field">
          <label class="form-label" for="new-password">Password</label>
          <input class="in form-control" id="new-password" name="password" type="password" required minlength="8" placeholder="Minimal 8 karakter">
          @error('password')<span class="msg" style="display:block">{{ $message }}</span>@enderror
        </div></div>
        <div class="col-md-6"><div class="field">
          <label class="form-label" for="new-role">Role</label>
          <select class="in form-select" id="new-role" name="role" required>
            <option value="">Pilih role</option>
            <option value="admin" @selected(old('role') === 'admin')>Admin</option>
            <option value="petugas" @selected(old('role') === 'petugas')>Petugas</option>
            <option value="siswa" @selected(old('role') === 'siswa')>Siswa</option>
          </select>
          @error('role')<span class="msg" style="display:block">{{ $message }}</span>@enderror
        </div></div>
        <div class="col-md-6"><div class="field">
          <label class="form-label" for="new-status">Status</label>
          <select class="in form-select" id="new-status" name="status" required>
            <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status') === 'nonaktif')>Nonaktif</option>
          </select>
        </div></div>
        </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary out" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan pengguna</button>
        </div>
      </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="m-user-detail" tabindex="-1" aria-labelledby="user-detail-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
      <div class="modal-header"><div><h5 class="modal-title" id="user-detail-title">Detail pengguna</h5><div class="text-muted small">Informasi lengkap akun pengguna.</div></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
      <div class="modal-body"><dl class="master-detail-grid" data-detail-grid></dl></div>
      <div class="modal-footer"><button type="button" class="btn btn-secondary out" data-bs-dismiss="modal">Tutup</button></div>
    </div></div>
  </div>

  <div class="modal fade" id="m-user-edit" tabindex="-1" aria-labelledby="user-edit-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"><div class="modal-content">
      <div class="modal-header"><div><h5 class="modal-title" id="user-edit-title">Edit pengguna</h5><div class="text-muted small">Perbarui informasi akun. Kosongkan password jika tidak ingin mengubahnya.</div></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
      <form method="POST" data-edit-form>
        @csrf
        @method('PUT')
        <input type="hidden" name="_modal" value="{{ old('_modal') }}">
        <div class="modal-body">
          @if ($errors->any())<div class="alert alert-danger">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="edit-user-name">Nama lengkap</label><input class="in form-control" id="edit-user-name" name="nama"></div>
            <div class="col-md-6"><label class="form-label" for="edit-user-username">Username</label><input class="in form-control" id="edit-user-username" name="username" required></div>
            <div class="col-md-6"><label class="form-label" for="edit-user-email">Email</label><input class="in form-control" id="edit-user-email" name="email" type="email" required></div>
            <div class="col-md-6"><label class="form-label" for="edit-user-password">Password baru</label><input class="in form-control" id="edit-user-password" name="password" type="password" minlength="8" placeholder="Kosongkan jika tidak diubah"></div>
            <div class="col-md-6"><label class="form-label" for="edit-user-role">Role</label><select class="in form-select" id="edit-user-role" name="role" required><option value="admin">Admin</option><option value="petugas">Petugas</option><option value="siswa">Siswa</option></select></div>
            <div class="col-md-6"><label class="form-label" for="edit-user-status">Status</label><select class="in form-select" id="edit-user-status" name="status" required><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select></div>
          </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary out" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan perubahan</button></div>
      </form>
    </div></div>
  </div>

  <div class="modal fade" id="m-user-status" tabindex="-1" aria-labelledby="user-status-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
      <div class="modal-header"><h5 class="modal-title" id="user-status-title">Ubah status akun?</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
      <form id="m-user-status-form" method="POST">
        @csrf
        @method('PATCH')
        <input type="hidden" name="status" value="">
        <div class="modal-body"><p class="mb-0" data-status-confirm-text>Tindakan status akun akan disimpan.</p></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary out" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary" data-status-confirm-button>Simpan</button>
        </div>
      </form>
    </div></div>
  </div>

  <div class="modal fade" id="m-user-delete" tabindex="-1" aria-labelledby="user-delete-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
      <div class="modal-header"><h5 class="modal-title" id="user-delete-title">Hapus pengguna?</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
      <div class="modal-body"><p id="user-delete-text" class="mb-0" data-delete-text>Akun pengguna akan dihapus dan tidak dapat digunakan kembali.</p></div>
      <form id="m-user-delete-form" data-delete-form method="POST">
        @csrf
        @method('DELETE')
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary out" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger danger">Hapus pengguna</button>
        </div>
      </form>
    </div></div>
  </div>
@endpush
