@extends('layouts.app')
@section('title', 'Data Petugas')@section('role', 'admin')@section('role_label', 'Admin')@section('crumb',
'Data Master
/ Data Petugas')@section('name', 'Admin Sekolah')@section('initial', 'A')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/utama.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('js/utama.js') }}" defer></script>
@endpush
@section('content')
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
                    data-master-count="{{ $petugas->total() }}">{{ $petugas->total() }}</b><em>Data petugas terdaftar</em>
            </div>
        </div>
        <div class="card master-data-card">
            <form class="master-filter-form master-filter-five" method="GET"
                action="{{ route('admin.data-petugas.index') }}" data-filter-form data-live-table-form
                data-live-results="[data-petugas-results]">
                <div class="search-field"><label class="form-label" for="petugas-search">Pencarian petugas</label><input
                        id="petugas-search" class="in form-control" type="search" name="q"
                        value="{{ request('q') }}" placeholder="Cari nama atau username"></div>
                <div class="field"><label class="form-label" for="petugas-status">Filter berdasarkan status
                        akun</label><select id="petugas-status" class="in form-select" name="status">
                        <option value="">Semua status</option>
                        <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                    </select></div>
                <div class="field"><label class="form-label" for="petugas-hak">Filter berdasarkan jabatan</label><select
                        id="petugas-hak" class="in form-select" name="hak">
                        <option value="">Semua jabatan</option>
                        @foreach ($hakOptions as $hak)
                            <option value="{{ $hak }}" @selected(request('hak') == $hak)>{{ $hak }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field"><label class="form-label" for="petugas-sort">Urutkan berdasarkan</label><select
                        id="petugas-sort" class="in form-select" name="sort">
                        <option value="name_asc" @selected(request('sort', 'name_asc') === 'name_asc')>Nama A-Z</option>
                        <option value="name_desc" @selected(request('sort') === 'name_desc')>Nama Z-A</option>
                        <option value="latest" @selected(request('sort') === 'latest')>Akun terbaru</option>
                        <option value="oldest" @selected(request('sort') === 'oldest')>Akun terlama</option>
                    </select></div>
                <div class="field master-filter-reset"><label class="form-label" aria-hidden="true">&nbsp;</label><button
                        class="btn btn-outline-secondary out" type="button"
                        data-master-reset="{{ route('admin.data-petugas.index') }}">Reset</button></div>
            </form>
            <div data-petugas-results>
                <p class="master-filter-summary">Menampilkan {{ $petugas->count() }} dari {{ $petugas->total() }} petugas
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
                            @forelse($petugas as $i=>$row)
                                <tr>
                                    <td>{{ $petugas->firstItem() + $i }}</td>
                                    <td><b>{{ $row->nama }}</b></td>
                                    <td>{{ $row->username }}</td>
                                    <td>{{ $row->user->email ?? '-' }}</td>
                                    <td>{{ $row->telepon ?? '-' }}</td>
                                    <td>{{ $row->hak ?? '-' }}</td>
                                    <td><span
                                            class="badge {{ ($row->status ?? ($row->user->status ?? 'aktif')) === 'aktif' ? 'o' : 'b' }}">{{ ucfirst($row->status ?? ($row->user->status ?? 'Aktif')) }}</span>
                                    </td>
                                    <td>
                                        <div class="master-actions">
                                            <button class="master-icon-btn master-view" type="button"
                                                data-detail="{{ json_encode([['label' => 'ID Petugas', 'value' => $row->idpetugas], ['label' => 'Nama', 'value' => $row->nama], ['label' => 'Username', 'value' => $row->username], ['label' => 'Email', 'value' => $row->user->email ?? '-'], ['label' => 'Telepon', 'value' => $row->telepon ?: '-'], ['label' => 'Hak/Jabatan', 'value' => $row->hak ?: '-'], ['label' => 'Status', 'value' => ucfirst($row->status ?? ($row->user->status ?? 'aktif'))]]) }}"
                                                data-detail-target="m-petugas-detail" title="Detail"><svg class="i">
                                                    <use href="#i-eye" />
                                                </svg></button>
                                            <button class="master-icon-btn master-edit" type="button"
                                                data-edit="{{ json_encode(['nama' => $row->nama, 'username' => $row->username, 'email' => $row->user->email, 'telepon' => $row->telepon, 'hak' => $row->hak, 'status' => $row->status]) }}"
                                                data-edit-url="{{ route('admin.data-petugas.update', $row) }}"
                                                data-edit-target="m-petugas-edit" title="Edit"><svg class="i">
                                                    <use href="#i-edit" />
                                                </svg></button>
                                            <button class="master-icon-btn master-delete" type="button" data-delete="1"
                                                data-delete-url="{{ route('admin.data-petugas.destroy', $row) }}"
                                                data-delete-target="m-petugas-delete"
                                                data-delete-message="Petugas {{ $row->nama }} beserta akun terkait akan dihapus."
                                                title="Hapus"><svg class="i">
                                                    <use href="#i-trash" />
                                                </svg></button>
                                        </div>
                                    </td>
                            </tr>@empty<tr>
                                    <td colspan="8">
                                        <div class="empty"><b>Belum ada petugas</b>Tambahkan petugas untuk memulai.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($petugas->hasPages())
                    <div class="master-pagination">{{ $petugas->withQueryString()->links() }}</div>
                @endif
            </div>
        </div>
    </div>
@endsection
@push('modals')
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
            <form action="{{ route('admin.data-petugas.store') }}" method="POST" class="master-form-grid">@csrf<input
                    type="hidden" name="_modal" value="{{ old('_modal') }}">
                @if ($errors->any())
                    <div class="master-validation-summary">
                        @foreach ($errors->all() as $error)
                            <span>{{ $error }}</span>
                        @endforeach
                    </div>
                @endif
                <div class="field"><label>Nama</label><input class="in" name="nama" value="{{ old('nama') }}"
                        required></div>
                <div class="field"><label>Username</label><input class="in" name="username"
                        value="{{ old('username') }}" required></div>
                <div class="field"><label>Email</label><input class="in" name="email"
                        value="{{ old('email') }}" type="email" required></div>
                <div class="field"><label>Password</label><input class="in" name="password" type="password"
                        minlength="8" required></div>
                <div class="field"><label>Telepon</label><input class="in" name="telepon"
                        value="{{ old('telepon') }}"></div>
                <div class="field"><label>Jabatan/Hak</label><input class="in" name="hak"
                        value="{{ old('hak') }}"></div>
                <div class="field"><label>Status</label><select class="in" name="status">
                        <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(old('status') === 'nonaktif')>Nonaktif</option>
                    </select></div>
                <div class="ac"><button type="button" class="btn out" data-close>Batal</button><button
                        class="btn" type="submit">Simpan petugas</button></div>
            </form>
        </div>
    </div>
    <div class="ov" id="m-petugas-edit" role="dialog">
        <div class="md">
            <h3>Edit petugas</h3>
            <form method="POST" data-edit-form class="master-form-grid">@csrf @method('PUT')<input type="hidden"
                    name="_modal" value="{{ old('_modal') }}">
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
            <form method="POST" data-delete-form>@csrf @method('DELETE')<div class="ac"><button type="button"
                        class="btn out" data-close>Batal</button><button class="btn danger" type="submit">Hapus
                        petugas</button></div>
            </form>
        </div>
    </div>
@endpush
