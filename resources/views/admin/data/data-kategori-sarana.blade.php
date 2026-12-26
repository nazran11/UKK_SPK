@extends('layouts.app')
@section('title', 'Kategori Sarana')@section('role', 'admin')@section('role_label', 'Admin')@section('crumb', 'Data
Master / Kategori Sarana')@section('name', 'Admin Sekolah')@section('initial', 'A')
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
                <h1>Kategori sarana</h1>
                <p>Kelola kategori untuk pengelompokan fasilitas sekolah.</p>
            </div><button class="btn btn-primary" type="button" data-open="m-kategori-add"><svg class="i">
                    <use href="#i-plus" />
                </svg>Tambah kategori</button>
        </div>
        <div class="card master-data-card">
            <form class="master-filter-form master-filter-four" method="GET" action="{{ route('admin.kategori-sarana.index') }}"
                data-filter-form data-live-table-form data-live-results="[data-category-results]">
                <div class="search-field"><label class="form-label" for="kategori-search">Pencarian kategori</label><input id="kategori-search" class="in form-control" type="search" name="q"
                        value="{{ request('q') }}" placeholder="Cari kode atau nama kategori"></div><div class="field"><label class="form-label" for="kategori-status">Filter berdasarkan status</label><select
                    id="kategori-status" class="in form-select" name="status" aria-label="Filter status kategori">
                    <option value="">Semua status</option>
                    <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                </select></div><div class="field"><label class="form-label" for="kategori-sort">Urutkan berdasarkan</label><select id="kategori-sort" class="in form-select" name="sort">
                    <option value="name_asc" @selected(request('sort', 'name_asc') === 'name_asc')>Nama A-Z</option>
                    <option value="name_desc" @selected(request('sort') === 'name_desc')>Nama Z-A</option>
                    <option value="latest" @selected(request('sort') === 'latest')>Terbaru</option>
                    <option value="oldest" @selected(request('sort') === 'oldest')>Terlama</option>
                </select></div><div class="field master-filter-reset"><label class="form-label" aria-hidden="true">&nbsp;</label><button class="btn btn-outline-secondary out" type="button"
                    data-master-reset="{{ route('admin.kategori-sarana.index') }}">Reset</button>
                </div>
            </form>
            <div data-category-results>
            <p class="master-filter-summary">Menampilkan {{ $kategori->count() }} dari {{ $kategori->total() }} kategori</p>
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
                        @forelse($kategori as $i=>$row)
                            <tr>
                                <td>{{ $kategori->firstItem() + $i }}</td>
                                <td><b>{{ $row->kode_kategori ?? '-' }}</b></td>
                                <td>{{ $row->ket_kategori }}</td>
                                <td>{{ $row->deskripsi ?? '-' }}</td>
                                <td>{{ $row->sarana_count }}</td>
                                <td><span
                                        class="badge {{ $row->status === 'aktif' ? 'o' : 'b' }}">{{ ucfirst($row->status) }}</span>
                                </td>
                                <td>
                                    <div class="master-actions"><button class="master-icon-btn master-view" type="button"
                                            data-detail="{{ json_encode([['label' => 'Kode kategori', 'value' => $row->kode_kategori ?: '-'], ['label' => 'Nama kategori', 'value' => $row->ket_kategori], ['label' => 'Deskripsi', 'value' => $row->deskripsi ?: '-'], ['label' => 'Status', 'value' => ucfirst($row->status)], ['label' => 'Jumlah sarana', 'value' => $row->sarana_count]]) }}"
                                            data-detail-target="m-kategori-detail" title="Detail"><svg class="i">
                                                <use href="#i-eye" />
                                            </svg></button><button class="master-icon-btn master-edit" type="button"
                                            data-edit="{{ json_encode(['kode_kategori' => $row->kode_kategori, 'ket_kategori' => $row->ket_kategori, 'deskripsi' => $row->deskripsi, 'status' => $row->status]) }}"
                                            data-edit-url="{{ route('admin.kategori-sarana.update', $row) }}"
                                            data-edit-target="m-kategori-edit" title="Edit"><svg class="i">
                                                <use href="#i-edit" />
                                            </svg></button><button class="master-icon-btn master-delete" type="button"
                                            data-delete="1"
                                            data-delete-url="{{ route('admin.kategori-sarana.destroy', $row) }}"
                                            data-delete-target="m-kategori-delete"
                                            data-delete-message="Kategori {{ $row->ket_kategori }} akan dihapus. Tidak dapat dihapus jika masih digunakan oleh sarana."
                                            title="Hapus"><svg class="i">
                                                <use href="#i-trash" />
                                            </svg></button></div>
                                </td>
                        </tr>@empty<tr>
                                <td colspan="7">
                                    <div class="empty"><b>Belum ada kategori</b>Tambahkan kategori untuk memulai.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($kategori->hasPages())
                <div class="master-pagination">{{ $kategori->withQueryString()->links() }}</div>
            @endif
            </div>
        </div>
    </div>
@endsection
@push('modals')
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
                <form action="{{ route('admin.kategori-sarana.store') }}" method="POST">@csrf<input type="hidden"
                        name="_modal" value="{{ old('_modal') }}">
                    <div class="modal-body">
                        <div class="row g-3">
                            @if ($errors->any())
                                <div class="col-12">
                                    <div class="alert alert-danger mb-0">
                                        @foreach ($errors->all() as $error)
                                            <div>{{ $error }}</div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            <div class="col-md-6"><label class="form-label">Kode kategori</label><input
                                    class="in form-control" name="kode_kategori" value="{{ old('kode_kategori') }}">
                            </div>
                            <div class="col-md-6"><label class="form-label">Nama kategori</label><input
                                    class="in form-control" name="ket_kategori" value="{{ old('ket_kategori') }}"
                                    required></div>
                            <div class="col-12"><label class="form-label">Deskripsi</label>
                                <textarea class="in form-control" name="deskripsi" rows="3">{{ old('deskripsi') }}</textarea>
                            </div>
                            <div class="col-md-6"><label class="form-label">Status</label><select class="in form-select"
                                    name="status">
                                    <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif</option>
                                    <option value="nonaktif" @selected(old('status') === 'nonaktif')>Nonaktif</option>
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
                <form method="POST" data-edit-form>@csrf @method('PUT')<input type="hidden" name="_modal" value="{{ old('_modal') }}">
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
                <form method="POST" data-delete-form>@csrf @method('DELETE')
                    <div class="modal-body"><p class="mb-0" data-delete-text>Tindakan ini tidak dapat dibatalkan.</p></div>
                    <div class="modal-footer"><button type="button" class="btn btn-secondary out" data-bs-dismiss="modal">Batal</button><button class="btn btn-danger danger" type="submit">Hapus kategori</button></div>
                </form>
            </div>
        </div>
    </div>
@endpush
