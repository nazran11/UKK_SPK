@extends('layouts.app')
@section('title', 'Buat Pengaduan')
@section('role', 'siswa')
@section('role_label', 'Siswa')
@section('crumb', 'Buat Pengaduan')
@section('name', Auth::user()->nama ?: Auth::user()->username)
@section('initial', strtoupper(substr(Auth::user()->username, 0, 1)))
@section('content')
  <div class="ph complaint-create-heading"><div><h1>Buat pengaduan</h1><p>Ceritakan kerusakan yang Anda temukan.</p></div></div>
  <div class="complaint-create-layout">
  <form class="card complaint-form complaint-create-form" action="{{ route('siswa.pengaduan.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($errors->any())<div class="master-validation-summary">@foreach ($errors->all() as $error)<span>{{ $error }}</span>@endforeach</div>@endif
    <div class="field"><label for="k">Kategori sarana</label><select class="in" id="k" name="id_Kategori" required><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->idkategori }}" @selected(old('id_Kategori')==$category->idkategori)>{{ $category->ket_kategori }}</option>@endforeach</select></div>
    <div class="field"><label for="lokasi">Lokasi</label><select class="in" id="lokasi" name="id_lokasi" required><option value="">Pilih lokasi</option>@foreach($locations as $location)<option value="{{ $location->id_lokasi }}" data-parent="{{ $location->parent_id }}" @selected(old('id_lokasi')==$location->id_lokasi)>{{ $location->parent ? $location->parent->nama_lokasi . ' / ' : '' }}{{ $location->nama_lokasi }}</option>@endforeach</select></div>
    <div class="field"><label for="sarana">Sarana</label><select class="in" id="sarana" name="id_sarana" required><option value="">Pilih sarana</option></select><small id="sarana-info" class="table-muted">Pilih kategori dan lokasi terlebih dahulu.</small></div>
    <div class="field full"><label for="jj">Judul pengaduan</label><input class="in" id="jj" name="judul" value="{{ old('judul') }}" maxlength="255" required></div>
    <div class="field full"><label for="dd">Deskripsi kerusakan</label><textarea class="in" id="dd" name="Ket" rows="4" required>{{ old('Ket') }}</textarea></div>
    <div class="field full"><label for="foto">Foto bukti</label><input class="in" id="foto" name="foto_bukti[]" type="file" accept=".jpg,.jpeg,.png,.webp" data-image-preview multiple><small>Pilih hingga 5 foto JPG, PNG, atau WEBP; maksimal 4 MB per foto.</small><div class="image-upload-preview" data-image-preview-container hidden></div></div>
    <div class="ac full complaint-form-actions"><a class="btn out" href="{{ route('siswa.dashboard') }}">Batal</a><button class="btn" type="submit">Kirim pengaduan</button></div>
  </form>
  <aside class="card complaint-create-aside">
    <div class="complaint-guide-heading"><span>Ringkasan pengaduan</span><small>Data dipilih langsung dari master</small></div>
    <div class="complaint-selection-preview">
      <div><span>Kategori</span><b data-preview-category>Belum dipilih</b></div>
      <div><span>Lokasi</span><b data-preview-location>Belum dipilih</b></div>
      <div><span>Sarana</span><b data-preview-asset>Belum dipilih</b></div>
    </div>
    <div class="complaint-guide">
      <div><b>1</b><p>Pilih kategori dan lokasi yang sesuai.</p></div>
      <div><b>2</b><p>Pilih sarana yang mengalami kerusakan.</p></div>
      <div><b>3</b><p>Tulis kerusakan singkat dan lampirkan foto jika ada.</p></div>
    </div>
  </aside>
  </div>
@endsection
@push('scripts')
<script src="{{ asset('js/pratinjau-gambar.js') }}" defer></script>
<script>
(function () {
  const category = document.getElementById('k');
  const location = document.getElementById('lokasi');
  const asset = document.getElementById('sarana');
  const info = document.getElementById('sarana-info');
  const previewCategory = document.querySelector('[data-preview-category]');
  const previewLocation = document.querySelector('[data-preview-location]');
  const previewAsset = document.querySelector('[data-preview-asset]');
  @php
    $assetOptions = [];
    foreach ($assets as $item) {
      $assetOptions[] = [
        'id' => (int) $item->id_sarana,
        'name' => $item->nama_sarana,
        'code' => $item->kode_sarana,
        'category' => (int) $item->idkategori,
        'location' => (int) $item->id_lokasi,
        'condition' => $item->kondisi,
      ];
    }
  @endphp
  const assets = @json($assetOptions);
  function refreshAssets() {
    if (previewCategory) previewCategory.textContent = category.options[category.selectedIndex]?.text || 'Belum dipilih';
    if (previewLocation) previewLocation.textContent = location.options[location.selectedIndex]?.text || 'Belum dipilih';
    const categoryId = Number(category.value);
    const locationId = Number(location.value);
    const current = Number(asset.value);
    asset.innerHTML = '<option value="">Pilih sarana</option>';
    if (!categoryId || !locationId) { info.textContent = 'Pilih kategori dan lokasi terlebih dahulu.'; return; }
    const matches = assets.filter(function (item) { return item.category === categoryId && item.location === locationId; });
    matches.forEach(function (item) { const option = document.createElement('option'); option.value = item.id; option.textContent = item.name + ' (' + item.code + ')'; if (item.id === current) option.selected = true; asset.appendChild(option); });
    info.textContent = matches.length ? matches.length + ' sarana tersedia.' : 'Tidak ada sarana aktif untuk kombinasi kategori dan lokasi ini.';
  }
  category.addEventListener('change', refreshAssets);
  location.addEventListener('change', refreshAssets);
  asset.addEventListener('change', function () { const item = assets.find(function (row) { return row.id === Number(asset.value); }); if (previewAsset) previewAsset.textContent = item ? item.name + ' (' + item.code + ')' : 'Belum dipilih'; info.textContent = item ? item.code + ' - Kategori dan lokasi sesuai data master. Kondisi: ' + item.condition.replace('_', ' ') : 'Pilih sarana dari data master.'; });
  refreshAssets();
})();
</script>
@endpush