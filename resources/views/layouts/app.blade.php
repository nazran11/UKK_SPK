<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title') | Pengaduan Sarana SMK TI Pembangunan Cimahi</title>
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/aplikasi.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pengelolaan-gambar.css') }}">
  <link rel="stylesheet" href="{{ asset('css/bootstrap-aplikasi.css') }}">
  <link rel="icon" href="{{ asset('images/smk-ti.png') }}">

  @stack('styles')
</head>

<body class="app-layout" @if(session('modal')) data-validation-modal="{{ session('modal') }}" @endif>
  @include('partials.icons')
  <div class="app">
    <aside class="side" id="side">
      <a class="brand app-school-brand" href="{{ route('home') }}"><img src="{{ asset('images/smk-ti.png') }}"
          alt="Logo SMK TI Pembangunan Cimahi"><span class="t">Sarana Pengaduan<small>SMK TI Pembangunan
            Cimahi</small></span></a>
      @include('partials.sidebar-' . $__env->yieldContent('role'))
    </aside>
    <div class="scrim" data-collapse></div>
    <div class="content">
      <header class="top">
        <div class="l">
          <button class="ib" data-collapse aria-label="Buka atau tutup menu" aria-controls="side"><svg class="i">
              <use href="#i-menu" />
            </svg></button>
          <span class="bc">@yield('role_label') / <b>@yield('crumb')</b></span>
        </div>
        <div class="r">
          <div class="clock" aria-live="off"><b data-time>00:00:00</b><small data-date>Memuat tanggal</small></div>
          <div class="dd"><button class="who" data-dd><span class="av">@if(Auth::user()->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists(Auth::user()->avatar))<img src="{{ route('lampiran.show', ['path' => Auth::user()->avatar]) }}" alt="" data-image-fallback><span class="avatar-fallback" hidden>@yield('initial', 'A')</span>@else @yield('initial', 'A') @endif</span>
              <div>@yield('name', 'Pengguna')<small>@yield('role_label')</small></div>
            </button>
            <div class="mn"><a href="{{ route('profil.edit') }}">Profil saya</a><form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rd">Keluar</button>
              </form>
            </div>
          </div>
        </div>
      </header>
      <main class="main pg" id="main">@yield('content')</main>
    </div>
  </div>
  <div class="modal fade logout-modal" id="logout-confirm-modal" tabindex="-1" aria-labelledby="logout-confirm-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title" id="logout-confirm-title">Konfirmasi Logout</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
        <form id="logout-confirm-form" method="POST">
          @csrf
          <div class="modal-body"><div class="logout-modal-icon mb-2"><svg class="i"><use href="#i-out" /></svg></div><p class="mb-0">Apakah Anda yakin ingin keluar dari akun sekarang?</p></div>
          <div class="modal-footer"><button type="button" class="btn btn-secondary out" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-danger danger">Ya, Logout</button></div>
        </form>
      </div>
    </div>
  </div>

  <div id="toasts" aria-live="polite">
    @if (session('login_success'))
      <div class="toast toast-success" role="status" data-auto-toast>
        <div class="toast-copy"><strong>Login Berhasil</strong><span>{{ session('login_success') }}</span></div>
        <button type="button" class="toast-close" aria-label="Tutup notifikasi">&times;</button>
      </div>
    @endif
    @if (session('success'))
      <div class="toast toast-success" role="status" data-auto-toast>
        <div class="toast-copy"><strong>Berhasil</strong><span>{{ session('success') }}</span></div>
        <button type="button" class="toast-close" aria-label="Tutup notifikasi">&times;</button>
      </div>
    @endif
    @if (session('error'))
      <div class="toast toast-error" role="alert" data-auto-toast>
        <div class="toast-copy"><strong>Gagal</strong><span>{{ session('error') }}</span></div>
        <button type="button" class="toast-close" aria-label="Tutup notifikasi">&times;</button>
      </div>
    @endif
    @if (session('warning'))
      <div class="toast toast-warning" role="status" data-auto-toast>
        <div class="toast-copy"><strong>Perhatian</strong><span>{{ session('warning') }}</span></div>
        <button type="button" class="toast-close" aria-label="Tutup notifikasi">&times;</button>
      </div>
    @endif
  </div>
  @stack('modals')
  <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('js/aplikasi.js') }}"></script>
  @stack('scripts')
</body>

</html>