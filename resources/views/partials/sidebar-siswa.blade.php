<div class="g t">UTAMA</div>
<a href="{{ route('siswa.dashboard') }}" data-tip="Dashboard"
    class="{{ request()->routeIs('siswa.dashboard') ? 'on' : '' }}" @if (request()->routeIs('siswa.dashboard')) aria-current="page" @endif><svg class="i">
        <use href="#i-home" />
    </svg><span class="t">Dashboard</span></a>
<div class="g t">PENGADUAN</div>
<a href="{{ route('siswa.buat-pengaduan') }}" data-tip="Buat Pengaduan"
    class="{{ request()->routeIs('siswa.buat-pengaduan') ? 'on' : '' }}" @if (request()->routeIs('siswa.buat-pengaduan')) aria-current="page" @endif><svg class="i">
        <use href="#i-plus" />
    </svg><span class="t">Buat Pengaduan</span></a>
<a href="{{ route('siswa.pengaduan.daftar') }}" data-tip="Pengaduan Saya" class="{{ request()->routeIs('siswa.pengaduan.daftar') || request()->routeIs('siswa.pengaduan.show') ? 'on' : '' }}" @if (request()->routeIs('siswa.pengaduan.daftar') || request()->routeIs('siswa.pengaduan.show')) aria-current="page" @endif><svg class="i">
        <use href="#i-clip" />
    </svg><span class="t">Pengaduan Saya</span></a>
<a href="{{ route('siswa.pengaduan.riwayat') }}" data-tip="Riwayat" class="{{ request()->routeIs('siswa.pengaduan.riwayat') ? 'on' : '' }}" @if (request()->routeIs('siswa.pengaduan.riwayat')) aria-current="page" @endif><svg class="i">
        <use href="#i-chat" />
    </svg><span class="t">Riwayat Pengaduan</span></a>
<div class="g t">KOMUNIKASI</div>
<a href="{{ route('chat.index') }}" data-tip="Chat" class="{{ request()->routeIs('chat.*') ? 'on' : '' }}" @if (request()->routeIs('chat.*')) aria-current="page" @endif><svg class="i">
        <use href="#i-clock" />
    </svg><span class="t">Chat</span></a>
<div class="g t">AKUN</div>
<a href="{{ route('profil.edit') }}" data-tip="Profil" class="{{ request()->routeIs('profil.*') ? 'on' : '' }}" @if (request()->routeIs('profil.*')) aria-current="page" @endif><svg class="i"><use href="#i-user" /></svg><span class="t">Profil</span></a>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" data-tip="Logout" class="lo"><svg class="i"><use href="#i-out" /></svg><span class="t">Logout</span></button>
</form>