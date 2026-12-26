@extends('layouts.app')
@section('title', 'Profil Saya')
@section('role', Auth::user()->role)
@section('role_label', ucfirst(Auth::user()->role))
@section('crumb', 'Profil Saya')
@section('name', $profileName)
@section('initial', strtoupper(substr($profileName, 0, 1)))
@push('styles')<link rel="stylesheet" href="{{ asset('css/utama.css') }}">@endpush
@section('content')
<div class="master-page profile-page">
  <div class="ph"><div><h1>Profil saya</h1><p>Perbarui nama dan foto profil yang digunakan di seluruh aplikasi.</p></div></div>
  <section class="card profile-card">
    <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="profile-card-layout">
        <div class="profile-image-column">
          <div class="profile-image-preview">
            @if($user->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar))
              <img src="{{ route('lampiran.show', ['path' => $user->avatar]) }}" alt="Foto profil saat ini" data-image-fallback>
              <span class="avatar-fallback" hidden>{{ strtoupper(substr($profileName, 0, 1)) }}</span>
            @else
              <span class="avatar-fallback">{{ strtoupper(substr($profileName, 0, 1)) }}</span>
            @endif
          </div>
          <label class="profile-upload-button" for="avatar">Pilih foto profil</label>
          <small class="profile-upload-help">JPG, PNG, atau WEBP, maksimal 2 MB.</small>
        </div>
        <div class="profile-form-column">
          @if($errors->any())
            <div class="master-validation-summary">@foreach($errors->all() as $error)<span>{{ $error }}</span>@endforeach</div>
          @endif
          <div class="field"><label for="nama">Nama lengkap</label><input class="in" id="nama" name="nama" value="{{ old('nama', $profileName) }}" maxlength="255" required>@error('nama')<span class="msg" style="display:block">{{ $message }}</span>@enderror</div>
          <div class="field"><label>Username</label><input class="in" value="{{ $user->username }}" readonly></div>
          <div class="field"><label>Email</label><input class="in" value="{{ $user->email ?: '-' }}" readonly></div>
          <div class="field profile-avatar-field"><label for="avatar">Foto profil</label><input class="in" id="avatar" name="avatar" type="file" accept=".jpg,.jpeg,.png,.webp" data-image-preview>@error('avatar')<span class="msg" style="display:block">{{ $message }}</span>@enderror</div>
          <div class="ac"><a class="btn out" href="{{ $user->role === 'admin' ? route('admin.dashboard') : ($user->role === 'petugas' ? route('petugas.dashboard') : route('siswa.dashboard')) }}">Kembali</a><button class="btn" type="submit">Simpan perubahan</button></div>
        </div>
      </div>
    </form>
  </section>
</div>
@endsection
@push('scripts')<script src="{{ asset('js/pratinjau-gambar.js') }}" defer></script>@endpush