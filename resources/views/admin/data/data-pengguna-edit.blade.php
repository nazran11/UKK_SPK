@extends('layouts.app')
@section('title', 'Edit Pengguna')
@section('role', 'admin')
@section('role_label', 'Admin')
@section('crumb', 'Data Master / Edit Pengguna')
@section('name', 'Admin Sekolah')
@section('initial', 'A')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/utama.css') }}">
@endpush

@section('content')
  <div class="master-page">
    <div class="ph">
      <div>
        <h1>Edit pengguna</h1>
        <p>Perbarui data akun <b>{{ $pengguna->username }}</b>.</p>
      </div>
      <a class="btn out" href="{{ route('admin.data-pengguna.index') }}">Kembali</a>
    </div>

    <div class="card master-edit-card">
      <form action="{{ route('admin.data-pengguna.update', $pengguna) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="field">
          <label for="username">Username</label>
          <input class="in" id="username" name="username" value="{{ old('username', $pengguna->username) }}" required>
          @error('username')<span class="msg" style="display:block">{{ $message }}</span>@enderror
        </div>

        <div class="field">
          <label for="email">Email</label>
          <input class="in" id="email" name="email" type="email" value="{{ old('email', $pengguna->email) }}" required>
          @error('email')<span class="msg" style="display:block">{{ $message }}</span>@enderror
        </div>

        <div class="field">
          <label for="password">Password baru</label>
          <input class="in" id="password" name="password" type="password" minlength="8" placeholder="Kosongkan jika tidak ingin mengubah">
          @error('password')<span class="msg" style="display:block">{{ $message }}</span>@enderror
        </div>

        <div class="field">
          <label for="role">Role</label>
          <select class="in" id="role" name="role" required>
            <option value="admin" @selected(old('role', $pengguna->role) === 'admin')>Admin</option>
            <option value="petugas" @selected(old('role', $pengguna->role) === 'petugas')>Petugas</option>
            <option value="siswa" @selected(old('role', $pengguna->role) === 'siswa')>Siswa</option>
          </select>
          @error('role')<span class="msg" style="display:block">{{ $message }}</span>@enderror
        </div>

        <div class="field">
          <label for="status">Status</label>
          <select class="in" id="status" name="status" required>
            <option value="aktif" @selected(old('status', $pengguna->status) === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status', $pengguna->status) === 'nonaktif')>Nonaktif</option>
          </select>
          @error('status')<span class="msg" style="display:block">{{ $message }}</span>@enderror
        </div>

        <div class="ac">
          <a class="btn out" href="{{ route('admin.data-pengguna.index') }}">Batal</a>
          <button type="submit" class="btn">Simpan perubahan</button>
        </div>
      </form>
    </div>
  </div>
@endsection
