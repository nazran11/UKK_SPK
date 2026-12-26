@extends('layouts.app')
@section('title', 'Dashboard Admin')@section('role', 'admin')@section('role_label', 'Admin')@section('crumb', 'Dashboard')@section('name', 'Admin Sekolah')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/dasbor.css') }}">

  @php
    $statusSum  = (int) $statusCounts->sum();
    $statusBase = max($statusSum, 1);
    $maxMonthly = max((int) ($monthlyReports->max('total') ?? 0), 1);
    $nBaru      = (int) ($statusCounts['baru'] ?? 0);
    $nSelesai   = (int) ($statusCounts['selesai'] ?? 0);
    $nProses    = max($statusSum - $nBaru - $nSelesai, 0);
    $persenSelesai = $statusSum ? round($nSelesai / $statusSum * 100) : 0;

    $tone      = fn ($s) => $s === 'selesai' ? 'ok' : ($s === 'baru' ? 'bad' : 'warn');
    $toneLabel = ['bad' => 'Baru', 'warn' => 'Diproses', 'ok' => 'Selesai'];
    $bulan     = ['01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr', '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu', '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des'];

    $condBase = max((int) $conditionCounts->sum(), 1);
    $condTone = fn ($c) => str_contains($c, 'berat') ? 'bad' : (str_contains($c, 'ringan') ? 'warn' : (str_contains($c, 'baik') ? 'ok' : 'info'));

    $master = [
      ['Kategori sarana', $summary['kategori'], 'i-grid', 'admin.kategori-sarana.index'],
      ['Lokasi', $summary['lokasi'], 'i-pin', 'admin.lokasi.index'],
      ['Sarana', $summary['sarana'], 'i-tool', 'admin.sarana.index'],
    ];
    $masterMax = max(collect($master)->max(1), 1);
  @endphp

  <div class="dx">

        <section class="dx-hero">
      <div>
        <p class="dx-date" data-dx-date>Memuat tanggal</p>
        <h1><span data-dx-greet>Selamat datang</span>, Admin</h1>
        <p class="dx-sub">
          @if ($statusSum)
            Ada <b>{{ $nBaru }}</b> pengaduan baru yang menunggu ditinjau. Sebanyak <b>{{ $persenSelesai }}%</b> dari seluruh pengaduan sudah selesai.
          @else
            Belum ada pengaduan yang masuk. Data akan tampil di sini setelah siswa mengirim aspirasi.
          @endif
        </p>
        <div class="dx-actions">
          <a class="dx-btn" href="{{ route('admin.pengaduan.daftar') }}">Lihat pengaduan<svg class="i"><use href="#i-arrow"/></svg></a>
          <a class="dx-btn dx-btn-ghost" href="{{ route('admin.data-pengguna.index') }}">Kelola pengguna</a>
        </div>
      </div>
      <div class="dx-chips" aria-label="Ringkasan status">
        <div class="dx-chip"><b data-dx-count="{{ $nBaru }}">{{ $nBaru }}</b><small>Baru</small></div>
        <div class="dx-chip"><b data-dx-count="{{ $nProses }}">{{ $nProses }}</b><small>Diproses</small></div>
        <div class="dx-chip"><b data-dx-count="{{ $nSelesai }}">{{ $nSelesai }}</b><small>Selesai</small></div>
      </div>
    </section>

        <section class="dx-row dx-kpis" aria-label="Ringkasan data">
      <a class="dx-card dx-kpi" href="{{ route('admin.data-pengguna.index') }}">
        <span class="dx-ic dx-t-primary"><svg class="i"><use href="#i-user"/></svg></span>
        <div><small>Total pengguna</small><b data-dx-count="{{ $summary['users'] }}">{{ $summary['users'] }}</b><em>Seluruh akun terdaftar</em></div>
        <svg class="i dx-go"><use href="#i-arrow"/></svg>
      </a>
      <div class="dx-card dx-kpi">
        <span class="dx-ic dx-t-info"><svg class="i"><use href="#i-user"/></svg></span>
        <div><small>Total siswa</small><b data-dx-count="{{ $summary['siswa'] }}">{{ $summary['siswa'] }}</b><em>Data siswa</em></div>
      </div>
      <div class="dx-card dx-kpi">
        <span class="dx-ic dx-t-ok"><svg class="i"><use href="#i-tool"/></svg></span>
        <div><small>Total petugas</small><b data-dx-count="{{ $summary['petugas'] }}">{{ $summary['petugas'] }}</b><em>Akun petugas</em></div>
      </div>
      <a class="dx-card dx-kpi" href="{{ route('admin.pengaduan.daftar') }}">
        <span class="dx-ic dx-t-warn"><svg class="i"><use href="#i-clip"/></svg></span>
        <div><small>Total pengaduan</small><b data-dx-count="{{ $summary['pengaduan'] }}">{{ $summary['pengaduan'] }}</b><em>Data aktual pengaduan</em></div>
        <svg class="i dx-go"><use href="#i-arrow"/></svg>
      </a>
    </section>

        <section class="dx-row dx-r2">
      <div class="dx-card" data-dx-reveal data-chart>
        <div class="dx-head">
          <div><h3>Pengaduan per bulan</h3><p>Arahkan kursor ke batang untuk melihat jumlahnya</p></div>
          @unless ($monthlyReports->isEmpty())
            <div class="dx-toggle" role="group" aria-label="Rentang waktu">
              <button type="button" data-range="6">6 bulan</button>
              <button type="button" class="on" data-range="12">12 bulan</button>
            </div>
          @endunless
        </div>

        @if ($monthlyReports->isEmpty())
          <div class="dx-empty"><b>Belum ada pengaduan</b>Grafik akan terisi setelah data pengaduan tersedia.</div>
        @else
          <div class="dx-plot">
            <div class="dx-y"><span>{{ $maxMonthly }}</span><span>{{ (int) round($maxMonthly / 2) }}</span><span>0</span></div>
            <div class="dx-bars">
              @foreach ($monthlyReports as $n => $item)
                @php
                  $bln   = $bulan[substr($item['period'], 5, 2)] ?? substr($item['period'], 5, 2);
                  $label = $bln . ' ' . substr($item['period'], 0, 4);
                  $p     = $item['total'] > 0 ? max(0.04, round($item['total'] / $maxMonthly, 3)) : 0.01;
                @endphp
                <button type="button" class="dx-bar {{ $item['total'] === $maxMonthly ? 'is-max' : '' }}" style="--p:{{ $p }};--n:{{ $n }}"
                        data-total="{{ $item['total'] }}" data-label="{{ $label }}" data-tip="{{ $label }}: {{ $item['total'] }} pengaduan"
                        aria-label="{{ $label }}: {{ $item['total'] }} pengaduan">
                  <i></i><span>{{ $bln }}</span>
                </button>
              @endforeach
            </div>
          </div>
          <dl class="dx-facts">
            <div><dt>Total periode</dt><dd data-sum>{{ $monthlyReports->sum('total') }}</dd></div>
            <div><dt>Rata-rata per bulan</dt><dd data-avg>{{ number_format($monthlyReports->sum('total') / max($monthlyReports->count(), 1), 1, ',', '.') }}</dd></div>
            <div><dt>Bulan tertinggi</dt><dd data-peak>-</dd></div>
          </dl>
        @endif
      </div>

      <div class="dx-card" data-dx-reveal>
        <div class="dx-head"><div><h3>Status pengaduan</h3><p>Sentuh bagian grafik atau daftar</p></div></div>
        @if ($statusCounts->isEmpty())
          <div class="dx-empty"><b>Belum ada status</b>Belum ada data aspirasi.</div>
        @else
          <div class="dx-donut">
            <svg viewBox="0 0 42 42" aria-hidden="true">
              <circle class="dx-ring" cx="21" cy="21" r="15.9155"/>
              @php $acc = 0; @endphp
              @foreach ($statusCounts as $status => $total)
                @php $pct = $total / $statusBase * 100; @endphp
                <circle class="dx-seg dx-tone-{{ $tone($status) }}" cx="21" cy="21" r="15.9155"
                        stroke-dasharray="{{ round(max($pct - 0.8, 0), 2) }} {{ round(100 - max($pct - 0.8, 0), 2) }}"
                        stroke-dashoffset="{{ round(25 - $acc, 2) }}"
                        data-i="{{ $loop->index }}" data-label="{{ ucfirst($status) }}" data-total="{{ $total }}" data-pct="{{ round($pct) }}"/>
                @php $acc += $pct; @endphp
              @endforeach
            </svg>
            <div class="dx-donut-center"><b data-donut-num>{{ $statusSum }}</b><small data-donut-lbl>Pengaduan</small></div>
          </div>
          <ul class="dx-leg">
            @foreach ($statusCounts as $status => $total)
              @php $percent = round(($total / $statusBase) * 100); @endphp
              <li data-seg-i="{{ $loop->index }}" tabindex="0">
                <i class="dx-dot dx-tone-{{ $tone($status) }}"></i><span>{{ ucfirst($status) }}</span><b>{{ $total }}</b><small>{{ $percent }}%</small>
              </li>
            @endforeach
          </ul>
        @endif
      </div>
    </section>

        <section class="dx-row dx-quick" aria-label="Aksi cepat">
      <a class="dx-card" href="{{ route('admin.data-pengguna.index') }}"><span class="dx-ic dx-t-primary"><svg class="i"><use href="#i-user"/></svg></span><div><b>Kelola pengguna</b><small>Akun siswa, petugas, admin</small></div><svg class="i dx-go"><use href="#i-arrow"/></svg></a>
      <a class="dx-card" href="{{ route('admin.sarana.index') }}"><span class="dx-ic dx-t-ok"><svg class="i"><use href="#i-tool"/></svg></span><div><b>Kelola sarana</b><small>Data dan kondisi sarana</small></div><svg class="i dx-go"><use href="#i-arrow"/></svg></a>
      <a class="dx-card" href="{{ route('admin.kategori-sarana.index') }}"><span class="dx-ic dx-t-info"><svg class="i"><use href="#i-grid"/></svg></span><div><b>Kelola kategori</b><small>Kelompok sarana</small></div><svg class="i dx-go"><use href="#i-arrow"/></svg></a>
      <a class="dx-card" href="{{ route('admin.lokasi.index') }}"><span class="dx-ic dx-t-warn"><svg class="i"><use href="#i-pin"/></svg></span><div><b>Kelola lokasi</b><small>Ruang dan area sekolah</small></div><svg class="i dx-go"><use href="#i-arrow"/></svg></a>
    </section>

        <section class="dx-row dx-r3">
      <div class="dx-card">
        <div class="dx-head">
          <div><h3>Pengaduan terbaru</h3><p>Saring menurut status</p></div>
          <a class="dx-link" href="{{ route('admin.pengaduan.daftar') }}">Semua<svg class="i"><use href="#i-arrow"/></svg></a>
        </div>
        @if ($latestReports->isEmpty())
          <div class="dx-empty"><b>Belum ada pengaduan</b>Pengaduan terbaru akan muncul di sini.</div>
        @else
          <div class="dx-filters" role="group" aria-label="Filter status">
            <button type="button" class="on" data-filter="semua">Semua</button>
            <button type="button" data-filter="bad">Baru</button>
            <button type="button" data-filter="warn">Diproses</button>
            <button type="button" data-filter="ok">Selesai</button>
          </div>
          <ul class="dx-list" data-list>
            @foreach ($latestReports as $report)
              @php
                $status = $report->aspirasi->status ?? 'baru';
                $t      = $tone($status);
                $nama   = $report->siswa->nama ?? '-';
              @endphp
              <li data-tone="{{ $t }}">
                <span class="dx-av">{{ mb_strtoupper(mb_substr($nama, 0, 1)) }}</span>
                <div class="dx-li-text"><b>{{ \Illuminate\Support\Str::limit($report->Ket, 52) }}</b><small>{{ $nama }} &middot; {{ $report->Lokasi }}</small></div>
                <span class="dx-badge dx-tone-{{ $t }}">{{ $toneLabel[$t] }}</span>
              </li>
            @endforeach
            <li class="dx-none" hidden>Tidak ada pengaduan dengan status ini.</li>
          </ul>
        @endif
      </div>

      <div class="dx-stack-col">
        <div class="dx-card" data-dx-reveal>
          <div class="dx-head"><div><h3>Ringkasan data master</h3><p>Tekan untuk mengelola</p></div></div>
          <ul class="dx-master">
            @foreach ($master as $m)
              <li><a href="{{ route($m[3]) }}">
                <span class="dx-ic dx-ic-sm dx-t-primary"><svg class="i"><use href="#{{ $m[2] }}"/></svg></span>
                <div><b>{{ $m[0] }}</b><div class="dx-meter"><i style="--w:{{ round($m[1] / $masterMax * 100) }}%"></i></div></div>
                <strong>{{ $m[1] }}</strong>
              </a></li>
            @endforeach
          </ul>
        </div>

        <div class="dx-card" data-dx-reveal>
          <div class="dx-head"><div><h3>Kondisi sarana</h3><p>Distribusi dari seluruh data sarana</p></div></div>
          @if ($conditionCounts->isEmpty())
            <div class="dx-empty"><b>Belum ada data sarana</b>Distribusi kondisi akan muncul setelah data tersedia.</div>
          @else
            <div class="dx-stack">
              @foreach ($conditionCounts as $condition => $total)
                <i class="dx-tone-{{ $condTone($condition) }}" style="--w:{{ round($total / $condBase * 100, 1) }}" data-cond-i="{{ $loop->index }}"></i>
              @endforeach
            </div>
            <ul class="dx-cond">
              @foreach ($conditionCounts as $condition => $total)
                <li data-cond-i="{{ $loop->index }}" tabindex="0">
                  <i class="dx-dot dx-tone-{{ $condTone($condition) }}"></i>
                  <span>{{ str_replace('_', ' ', ucfirst($condition)) }}</span>
                  <b>{{ $total }} sarana</b><small>{{ round($total / $condBase * 100) }}%</small>
                </li>
              @endforeach
            </ul>
          @endif
        </div>
      </div>
    </section>
  </div>

  <script>
    (function () {
      var root = document.querySelector('.dx');
      if (!root) return;
      root.classList.add('dx-js');
      var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      var jam = Number(new Date().toLocaleString('en-GB', { hour: '2-digit', hour12: false, timeZone: 'Asia/Jakarta' }));
      root.querySelector('[data-dx-greet]').textContent = jam < 11 ? 'Selamat pagi' : jam < 15 ? 'Selamat siang' : jam < 18 ? 'Selamat sore' : 'Selamat malam';
      root.querySelector('[data-dx-date]').textContent = new Date().toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', timeZone: 'Asia/Jakarta' });

      function hitung(el) {
        var target = Number(el.dataset.dxCount), mulai = performance.now();
        if (reduce || !target) { el.textContent = target; return; }
        (function langkah(sekarang) {
          var p = Math.min((sekarang - mulai) / 1100, 1);
          el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
          if (p < 1) requestAnimationFrame(langkah);
        })(mulai);
      }
      var angka = root.querySelectorAll('[data-dx-count]');
      var kartu = root.querySelectorAll('[data-dx-reveal]');
      if ('IntersectionObserver' in window) {
        angka.forEach(function (el) { if (!reduce) el.textContent = '0'; });
        var io = new IntersectionObserver(function (entries) {
          entries.forEach(function (e) {
            if (!e.isIntersecting) return;
            if (e.target.dataset.dxCount !== undefined) hitung(e.target);
            else e.target.classList.add('go');
            io.unobserve(e.target);
          });
        }, { threshold: 0.2 });
        angka.forEach(function (el) { io.observe(el); });
        kartu.forEach(function (el) { io.observe(el); });
      } else {
        kartu.forEach(function (el) { el.classList.add('go'); });
      }

      var chart = root.querySelector('[data-chart]');
      if (chart && chart.querySelector('.dx-bar')) {
        var bars = [].slice.call(chart.querySelectorAll('.dx-bar'));
        var tombol = chart.querySelectorAll('[data-range]');
        var ubahRentang = function (n) {
          bars.forEach(function (b, i) { b.hidden = i < bars.length - n; });
          var tampil = bars.filter(function (b) { return !b.hidden; });
          var jumlah = tampil.reduce(function (s, b) { return s + Number(b.dataset.total); }, 0);
          var puncak = tampil.reduce(function (a, b) { return Number(b.dataset.total) > Number(a.dataset.total) ? b : a; }, tampil[0]);
          chart.querySelector('[data-sum]').textContent = jumlah;
          chart.querySelector('[data-avg]').textContent = (jumlah / tampil.length).toFixed(1).replace('.', ',');
          chart.querySelector('[data-peak]').textContent = jumlah ? puncak.dataset.label + ' (' + puncak.dataset.total + ')' : '-';
          tombol.forEach(function (t) { t.classList.toggle('on', Number(t.dataset.range) === n); });
        };
        tombol.forEach(function (t) { t.addEventListener('click', function () { ubahRentang(Number(t.dataset.range)); }); });
        ubahRentang(12);
      }

      var seg = root.querySelectorAll('.dx-seg');
      var itemStatus = root.querySelectorAll('[data-seg-i]');
      var angkaTengah = root.querySelector('[data-donut-num]');
      var labelTengah = root.querySelector('[data-donut-lbl]');
      if (seg.length) {
        var awalAngka = angkaTengah.textContent, awalLabel = labelTengah.textContent;
        var sorot = function (i) {
          seg.forEach(function (s) { s.classList.toggle('dim', s.dataset.i !== String(i)); });
          itemStatus.forEach(function (li) { li.classList.toggle('on', li.dataset.segI === String(i)); });
          var s = seg[i];
          angkaTengah.textContent = s.dataset.pct + '%';
          labelTengah.textContent = s.dataset.label + ' (' + s.dataset.total + ')';
        };
        var reset = function () {
          seg.forEach(function (s) { s.classList.remove('dim'); });
          itemStatus.forEach(function (li) { li.classList.remove('on'); });
          angkaTengah.textContent = awalAngka;
          labelTengah.textContent = awalLabel;
        };
        seg.forEach(function (s, i) {
          s.addEventListener('mouseenter', function () { sorot(i); });
          s.addEventListener('mouseleave', reset);
        });
        itemStatus.forEach(function (li, i) {
          li.addEventListener('mouseenter', function () { sorot(i); });
          li.addEventListener('focus', function () { sorot(i); });
          li.addEventListener('mouseleave', reset);
          li.addEventListener('blur', reset);
        });
      }

      var kondisi = root.querySelectorAll('[data-cond-i]');
      kondisi.forEach(function (el) {
        var tandai = function (nyala) {
          kondisi.forEach(function (x) {
            x.classList.toggle('on', nyala && x.dataset.condI === el.dataset.condI);
            x.classList.toggle('dim', nyala && x.dataset.condI !== el.dataset.condI);
          });
        };
        el.addEventListener('mouseenter', function () { tandai(true); });
        el.addEventListener('focus', function () { tandai(true); });
        el.addEventListener('mouseleave', function () { tandai(false); });
        el.addEventListener('blur', function () { tandai(false); });
      });

      var daftar = root.querySelector('[data-list]');
      if (daftar) {
        var baris = daftar.querySelectorAll('li[data-tone]');
        var kosong = daftar.querySelector('.dx-none');
        var chip = root.querySelectorAll('[data-filter]');
        chip.forEach(function (c) {
          c.addEventListener('click', function () {
            var pilih = c.dataset.filter, ada = 0;
            chip.forEach(function (x) { x.classList.toggle('on', x === c); });
            baris.forEach(function (li) {
              var cocok = pilih === 'semua' || li.dataset.tone === pilih;
              li.hidden = !cocok;
              if (cocok) ada++;
            });
            kosong.hidden = ada > 0;
          });
        });
      }
    })();
  </script>
@endsection