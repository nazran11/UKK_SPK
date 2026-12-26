@extends('layouts.auth')
@section('title','Reset kata sandi')
@section('form_tag')
    action="{{ route('password.update') }}" method="POST"
@endsection
@section('form')
<h1>Buat kata sandi baru</h1><p>Gunakan minimal 8 karakter.</p>
<input type="hidden" name="token" value="{{ $token }}">
<div class="field"><label for="reset-email">Email</label><input class="in" id="reset-email" name="email" type="email" value="{{ old('email', $email) }}" required></div>
<div class="field"><label for="p1">Kata sandi baru</label><div class="pw"><input class="in" id="p1" name="password" type="password" required minlength="8" data-meter="m1"><button type="button" data-pw="p1" aria-controls="p1"><svg class="i"><use href="#i-eye" /></svg><span data-pw-text>Tampilkan</span></button></div><div class="meter" id="m1" data-s="0"><i></i><i></i><i></i><i></i></div>@error('password')<span class="msg" style="display:block">{{ $message }}</span>@enderror</div>
<div class="field"><label for="p2">Konfirmasi kata sandi</label><div class="pw"><input class="in" id="p2" name="password_confirmation" type="password" required minlength="8"><button type="button" data-pw="p2" aria-controls="p2"><svg class="i"><use href="#i-eye" /></svg><span data-pw-text>Tampilkan</span></button></div></div>
<button class="btn block lg" type="submit">Simpan kata sandi</button>
@endsection
