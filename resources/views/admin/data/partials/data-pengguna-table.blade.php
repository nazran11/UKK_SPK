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
          <td><span class="badge {{ $user->status === 'aktif' ? 'o' : 'b' }}" data-user-status-badge>{{ ucfirst($user->status) }}</span></td>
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
        <tr><td colspan="5"><div class="empty"><b>Tidak ada pengguna yang cocok</b>Ubah kata kunci atau filter pencarian.</div></td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@if ($users->hasPages())
  <div class="master-pagination" data-user-pagination>{{ $users->onEachSide(1)->links() }}</div>
@endif
