@if ($paginator->hasPages())
<nav class="audit-pagination" role="navigation" aria-label="Navigasi halaman audit log">
  <p class="audit-pagination-info">
    Menampilkan <strong>{{ $paginator->firstItem() }}</strong>-<strong>{{ $paginator->lastItem() }}</strong>
    dari <strong>{{ $paginator->total() }}</strong> aktivitas
  </p>
  <div class="audit-pagination-controls">
    @if ($paginator->onFirstPage())
      <span class="audit-page-btn audit-page-btn-disabled" aria-disabled="true" aria-label="Halaman sebelumnya"><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></span>
    @else
      <a class="audit-page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
    @endif

    @foreach ($elements as $element)
      @if (is_string($element))
        <span class="audit-page-ellipsis">{{ $element }}</span>
      @endif
      @if (is_array($element))
        @foreach ($element as $page => $url)
          @if ($page == $paginator->currentPage())
            <span class="audit-page-btn audit-page-active" aria-current="page">{{ $page }}</span>
          @else
            <a class="audit-page-btn" href="{{ $url }}" aria-label="Ke halaman {{ $page }}">{{ $page }}</a>
          @endif
        @endforeach
      @endif
    @endforeach

    @if ($paginator->hasMorePages())
      <a class="audit-page-btn audit-page-next" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
    @else
      <span class="audit-page-btn audit-page-btn-disabled" aria-disabled="true" aria-label="Halaman berikutnya"><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></span>
    @endif
  </div>
</nav>
@endif
