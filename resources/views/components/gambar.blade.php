@props(['src' => null, 'alt' => 'Gambar lampiran', 'class' => '', 'missing' => 'Gambar tidak tersedia'])
@if($src)
  <img src="{{ $src }}" alt="{{ $alt }}" class="{{ $class }}" loading="lazy" decoding="async" data-image-fallback>
  <div class="empty image-fallback" hidden><b>Gambar tidak dapat dimuat</b>Periksa file atau alamat gambar.</div>
@else
  <div class="empty"><b>{{ $missing }}</b></div>
@endif