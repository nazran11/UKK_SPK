@php
    $isHandling = request()->routeIs('petugas.pengaduan.*');
    $isResolution = request()->routeIs('petugas.penyelesaian.*');
@endphp
<div class="g t">UTAMA</div>
<a href="{{ route('petugas.dashboard') }}" data-tip="Dashboard" class="{{ request()->routeIs('petugas.dashboard') ? 'on' : '' }}" @if (request()->routeIs('petugas.dashboard')) aria-current="page" @endif><svg class="i">
        <use href="#i-home" />
    </svg><span class="t">Dashboard</span></a>
<div class="g t">DATA SEKOLAH</div>
<a href="{{ route('petugas.data-siswa.index') }}" data-tip="Data Siswa" class="{{ request()->routeIs('petugas.data-siswa.*') ? 'on' : '' }}" @if (request()->routeIs('petugas.data-siswa.*')) aria-current="page" @endif><svg class="i"><use href="#i-user" /></svg><span class="t">Data Siswa</span></a>
<div class="g t">PENGADUAN</div>
<a href="{{ route('petugas.pengaduan.daftar') }}" data-tip="Tugas Saya" class="{{ $isHandling ? 'on' : '' }}" @if ($isHandling) aria-current="page" @endif><svg class="i">
        <use href="#i-tool" />
    </svg><span class="t">Tugas Saya</span></a>
<a href="{{ route('petugas.reports.index') }}" data-tip="Laporan" class="{{ request()->routeIs('petugas.reports.*') ? 'on' : '' }}" @if (request()->routeIs('petugas.reports.*')) aria-current="page" @endif><svg class="i"><use href="#i-db" /></svg><span class="t">Laporan</span></a>
<a href="{{ route('petugas.penyelesaian.index') }}" data-tip="Penyelesaian" class="{{ $isResolution ? 'on' : '' }}" @if ($isResolution) aria-current="page" @endif><svg class="i">
        <use href="#i-check" />
    </svg><span class="t">Penyelesaian</span></a>
<div class="g t">KOMUNIKASI</div>
<a href="{{ route('chat.index') }}" data-tip="Percakapan" class="{{ request()->routeIs('chat.*') ? 'on' : '' }}" @if (request()->routeIs('chat.*')) aria-current="page" @endif><svg class="i">
        <use href="#i-chat" />
    </svg><span class="t">Percakapan</span></a>
<div class="g t">AKUN</div>
<a href="{{ route('profil.edit') }}" data-tip="Profil" class="{{ request()->routeIs('profil.*') ? 'on' : '' }}" @if (request()->routeIs('profil.*')) aria-current="page" @endif><svg class="i"><use href="#i-user" /></svg><span class="t">Profil</span></a>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" data-tip="Logout" class="lo"><svg class="i"><use href="#i-out" /></svg><span class="t">Logout</span></button>
</form>