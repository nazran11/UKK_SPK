@extends('layouts.auth')

@section('title', 'Masuk')

@section('form_tag')
    action="{{ route('login.process') }}" method="POST"
@endsection

@section('form')
    <h1>Masuk ke akun Anda</h1>
    <p>Gunakan username atau email yang diberikan sekolah.</p>
    <div class="field">
        <label for="u">Username atau email</label>
        <div class="iw">
            <svg class="i">
                <use href="#i-user" />
            </svg>

            <input
                class="in"
                id="u"
                name="login"
                value="{{ old('login') }}"
                required
                placeholder="nama@sekolah.sch.id"
                autocomplete="username"
            >
        </div>

        @error('login')
            <span class="msg" style="display: block">{{ $message }}</span>
        @else
            <span class="msg">Isi username atau email.</span>
        @enderror
    </div>

    <div class="field">
        <label for="p">Kata sandi</label>

        <div class="iw pw">
            <svg class="i">
                <use href="#i-lock" />
            </svg>

            <input
                class="in"
                id="p"
                name="password"
                type="password"
                required
                placeholder="Masukkan kata sandi"
                autocomplete="current-password"
            >

            <button type="button" data-pw="p" aria-controls="p"><svg class="i"><use href="#i-eye" /></svg><span data-pw-text>Tampilkan</span></button>
        </div>

        @error('password')
            <span class="msg" style="display: block">{{ $message }}</span>
        @else
            <span class="msg">Isi kata sandi.</span>
        @enderror
    </div>

    <div class="row2">
        <label class="chk">
            <input type="checkbox" name="remember" value="1">
            Ingat saya
        </label>

        <a href="{{ route('password.request') }}" class="lnk">
            Lupa kata sandi?
        </a>
    </div>

    <button class="btn block lg" type="submit">
        Masuk
        <svg class="i">
            <use href="#i-arrow" />
        </svg>
    </button>
@endsection