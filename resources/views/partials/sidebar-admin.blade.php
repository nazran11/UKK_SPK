@php
    $isDataMaster = request()->routeIs('admin.data-pengguna.*') || request()->routeIs('admin.data-siswa.*') || request()->routeIs('admin.data-petugas.*') || request()->routeIs('admin.kategori-sarana.*') || request()->routeIs('admin.lokasi.*') || request()->routeIs('admin.sarana.*');
    $isComplaints = request()->routeIs('admin.pengaduan.*');
    $isTransactions = request()->routeIs('admin.transaksi.*');
    $isReports = request()->routeIs('admin.reports.*') || request()->routeIs('admin.audit.*');
@endphp
<div class="g t">UTAMA</div>
<a href="{{ route('admin.dashboard') }}" data-tip="Dashboard"
    class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif><svg class="i">
        <use href="#i-home" />
    </svg><span class="t">Dashboard</span></a>
<div class="g t">KELOLA</div>
<details {{ $isDataMaster ? 'open' : '' }} class="{{ $isDataMaster ? 'parent-active' : '' }}">
    <summary data-tip="Data Master"><svg class="i">
            <use href="#i-db" />
        </svg><span class="t">Data Master</span></summary>
    <div class="sub">
        <a href="{{ route('admin.data-pengguna.index') }}" class="{{ request()->routeIs('admin.data-pengguna.*') ? 'on' : '' }}" @if (request()->routeIs('admin.data-pengguna.*')) aria-current="page" @endif><span class="t">Data Pengguna</span></a>
        <a href="{{ route('admin.data-siswa.index') }}" class="{{ request()->routeIs('admin.data-siswa.*') ? 'on' : '' }}" @if (request()->routeIs('admin.data-siswa.*')) aria-current="page" @endif><span class="t">Data Siswa</span></a>
        <a href="{{ route('admin.data-petugas.index') }}" class="{{ request()->routeIs('admin.data-petugas.*') ? 'on' : '' }}" @if (request()->routeIs('admin.data-petugas.*')) aria-current="page" @endif><span class="t">Data Petugas</span></a>
        <a href="{{ route('admin.kategori-sarana.index') }}" class="{{ request()->routeIs('admin.kategori-sarana.*') ? 'on' : '' }}" @if (request()->routeIs('admin.kategori-sarana.*')) aria-current="page" @endif><span class="t">Kategori Sarana</span></a>
        <a href="{{ route('admin.lokasi.index') }}" class="{{ request()->routeIs('admin.lokasi.*') ? 'on' : '' }}" @if (request()->routeIs('admin.lokasi.*')) aria-current="page" @endif><span class="t">Lokasi</span></a>
        <a href="{{ route('admin.sarana.index') }}" class="{{ request()->routeIs('admin.sarana.*') ? 'on' : '' }}" @if (request()->routeIs('admin.sarana.*')) aria-current="page" @endif><span class="t">Data Sarana</span></a>
    </div>
</details>
<details {{ $isComplaints ? 'open' : '' }} class="{{ $isComplaints ? 'parent-active' : '' }}">
    <summary data-tip="Pengaduan"><svg class="i">
            <use href="#i-clip" />
        </svg><span class="t">Pengaduan</span></summary>
    <div class="sub">
        <a href="{{ route('admin.pengaduan.daftar') }}" class="{{ request()->routeIs('admin.pengaduan.daftar') || request()->routeIs('admin.pengaduan.show') ? 'on' : '' }}" @if (request()->routeIs('admin.pengaduan.daftar') || request()->routeIs('admin.pengaduan.show')) aria-current="page" @endif><span
                class="t">Semua Pengaduan</span></a><a href="{{ route('admin.pengaduan.masuk') }}" class="{{ request()->routeIs('admin.pengaduan.masuk') ? 'on' : '' }}" @if (request()->routeIs('admin.pengaduan.masuk')) aria-current="page" @endif><span class="t">Pengaduan Masuk</span></a><a
            href="{{ route('admin.pengaduan.diproses') }}" class="{{ request()->routeIs('admin.pengaduan.diproses') ? 'on' : '' }}" @if (request()->routeIs('admin.pengaduan.diproses')) aria-current="page" @endif><span class="t">Pengaduan Diproses</span></a><a href="{{ route('admin.pengaduan.selesai') }}" class="{{ request()->routeIs('admin.pengaduan.selesai') ? 'on' : '' }}" @if (request()->routeIs('admin.pengaduan.selesai')) aria-current="page" @endif><span class="t">Pengaduan Selesai</span></a><a href="{{ route('admin.pengaduan.riwayat') }}" class="{{ request()->routeIs('admin.pengaduan.riwayat') ? 'on' : '' }}" @if (request()->routeIs('admin.pengaduan.riwayat')) aria-current="page" @endif><span class="t">Riwayat</span></a>
    </div>
</details>
<details {{ $isTransactions ? 'open' : '' }} class="{{ $isTransactions ? 'parent-active' : '' }}">
    <summary data-tip="Transaksi"><svg class="i">
            <use href="#i-swap" />
        </svg><span class="t">Transaksi</span></summary>
    <div class="sub"><a href="{{ route('admin.transaksi.verify') }}" class="{{ request()->routeIs('admin.transaksi.verify') ? 'on' : '' }}" @if (request()->routeIs('admin.transaksi.verify')) aria-current="page" @endif><span class="t">Verifikasi</span></a><a href="{{ route('admin.transaksi.assignment') }}" class="{{ request()->routeIs('admin.transaksi.assignment') ? 'on' : '' }}" @if (request()->routeIs('admin.transaksi.assignment')) aria-current="page" @endif><span class="t">Penugasan</span></a><a
            href="{{ route('admin.transaksi.handling') }}" class="{{ request()->routeIs('admin.transaksi.handling') ? 'on' : '' }}" @if (request()->routeIs('admin.transaksi.handling')) aria-current="page" @endif><span class="t">Penanganan</span></a><a href="{{ route('admin.transaksi.resolution') }}" class="{{ request()->routeIs('admin.transaksi.resolution') ? 'on' : '' }}" @if (request()->routeIs('admin.transaksi.resolution')) aria-current="page" @endif><span class="t">Penyelesaian</span></a></div>
</details>
<div class="g t">LAPORAN</div>
<details {{ $isReports ? 'open' : '' }} class="{{ $isReports ? 'parent-active' : '' }}">
    <summary data-tip="Laporan"><svg class="i"><use href="#i-chart" /></svg><span class="t">Laporan</span></summary>
    <div class="sub">
        <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.index') ? 'on' : '' }}" @if (request()->routeIs('admin.reports.index')) aria-current="page" @endif><span class="t">Laporan Data Pengaduan</span></a>
        <a href="{{ route('admin.reports.handling') }}" class="{{ request()->routeIs('admin.reports.handling') ? 'on' : '' }}" @if (request()->routeIs('admin.reports.handling')) aria-current="page" @endif><span class="t">Laporan Penanganan Pengaduan</span></a>
        <a href="{{ route('admin.reports.performance') }}" class="{{ request()->routeIs('admin.reports.performance') ? 'on' : '' }}" @if (request()->routeIs('admin.reports.performance')) aria-current="page" @endif><span class="t">Laporan Kinerja Petugas</span></a>
        <a href="{{ route('admin.reports.damage') }}" class="{{ request()->routeIs('admin.reports.damage') ? 'on' : '' }}" @if (request()->routeIs('admin.reports.damage')) aria-current="page" @endif><span class="t">Laporan Kerusakan Sarana</span></a>
        <a href="{{ route('admin.audit.index') }}" class="{{ request()->routeIs('admin.audit.*') ? 'on' : '' }}" @if (request()->routeIs('admin.audit.*')) aria-current="page" @endif><span class="t">Laporan Aktivitas Sistem</span></a>
    </div>
</details>

<div class="g t">KOMUNIKASI</div>
<a href="{{ route('chat.index') }}" data-tip="Percakapan" class="{{ request()->routeIs('chat.*') ? 'on' : '' }}" @if (request()->routeIs('chat.*')) aria-current="page" @endif><svg class="i"><use href="#i-chat" /></svg><span class="t">Percakapan</span></a>
<div class="g t">AKUN</div>
<a href="{{ route('profil.edit') }}" data-tip="Profil" class="{{ request()->routeIs('profil.*') ? 'on' : '' }}" @if (request()->routeIs('profil.*')) aria-current="page" @endif><svg class="i"><use href="#i-user" /></svg><span class="t">Profil</span></a>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" data-tip="Logout" class="lo"><svg class="i"><use href="#i-out" /></svg><span class="t">Logout</span></button>
</form>