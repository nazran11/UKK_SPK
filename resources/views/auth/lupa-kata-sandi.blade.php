@extends('layouts.auth')
@section('title', 'Lupa kata sandi')
@section('form_tag')
    action="{{ route('password.email') }}" method="POST"
@endsection
@section('form')
    <h1>
        Lupa kata sandi?</h1>
    <p>Masukkan email akun Anda. Kami kirim tautan untuk membuat kata sandi baru.</p>
    <div class="field"><label for="e">Email</label>
        <div class="iw"><svg class="i">
                <use href="#i-mail" />
            </svg><input class="in" id="e" name="email" type="email" value="{{ old('email') }}" required
                placeholder="nama@sekolah.sch.id"></div>
        @error('email')
        <span class="msg" style="display:block">{{ $message }}</span>@else<span class="msg">Isi alamat
                email.</span>
        @enderror
    </div>
    <button class="btn block lg" type="submit">Kirim instruksi</button>
    <p class="back-link"><a href="{{ route('login') }}" class="lnk">Kembali ke halaman masuk</a></p>
@endsection
