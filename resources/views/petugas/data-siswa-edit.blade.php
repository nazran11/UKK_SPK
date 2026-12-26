@extends('layouts.app')
@section('title','Edit Siswa')@section('role','petugas')@section('role_label','Petugas')@section('crumb','Data Sekolah / Edit Siswa')@section('name',Auth::user()->nama ?: Auth::user()->username)@section('initial',strtoupper(substr(Auth::user()->nama ?: Auth::user()->username,0,1)))
@push('styles')<link rel="stylesheet" href="{{ asset('css/utama.css') }}">@endpush
@section('content')
<div class="master-page"><div class="ph"><div><h1>Edit siswa</h1><p>Perbarui profil siswa dan akun relasinya.</p></div><a class="btn out" href="{{ route('petugas.data-siswa.index') }}">Kembali</a></div>
<div class="card master-edit-card"><form action="{{ route('petugas.data-siswa.update',$siswa) }}" method="POST">@csrf @method('PUT')
<div class="field"><label>NIS</label><input class="in" name="nis" value="{{ old('nis',$siswa->nis) }}" readonly>@error('nis')<span class="msg" style="display:block">{{ $message }}</span>@enderror</div>
<div class="field"><label>Nama</label><input class="in" name="nama" value="{{ old('nama',$siswa->nama) }}" required></div>
<div class="field"><label>Email akun</label><input class="in" name="email" type="email" value="{{ old('email',optional($siswa->user)->email) }}" required></div>
<div class="field"><label>Username akun</label><input class="in" name="username" value="{{ old('username',optional($siswa->user)->username) }}" required></div>
<div class="field"><label>Password baru</label><input class="in" name="password" type="password" minlength="8" placeholder="Kosongkan jika tidak ingin mengubah"></div>
<div class="field"><label>Kelas</label><input class="in" name="kelas" value="{{ old('kelas',$siswa->kelas) }}"></div><div class="field"><label>Telepon</label><input class="in" name="telepon" value="{{ old('telepon',$siswa->telepon) }}"></div><div class="field"><label>Tanggal lahir</label><input class="in" name="tgllahir" type="date" value="{{ old('tgllahir',optional($siswa->tgllahir)->format('Y-m-d')) }}"></div><div class="field"><label>Status akun</label><select class="in" name="status"><option value="aktif" @selected(old('status',$siswa->status)==='aktif')>Aktif</option><option value="nonaktif" @selected(old('status',$siswa->status)==='nonaktif')>Nonaktif</option></select></div>
<div class="ac"><a class="btn out" href="{{ route('petugas.data-siswa.index') }}">Batal</a><button class="btn" type="submit">Simpan perubahan</button></div></form></div></div>
@endsection
