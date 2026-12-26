<div class="report-export-toolbar" aria-label="Toolbar laporan">
    @if(!empty($printRoute))
        <a class="report-export-btn" href="{{ $printRoute }}" target="_blank" rel="noopener">
            <svg class="i" aria-hidden="true"><use href="#i-print" /></svg>
            <span>Cetak</span>
        </a>
    @endif
    @if(!empty($pdfRoute))
        <a class="report-export-btn" href="{{ $pdfRoute }}">
            <svg class="i" aria-hidden="true"><use href="#i-file" /></svg>
            <span>PDF</span>
        </a>
    @endif
    @if(!empty($csvRoute))
        <a class="report-export-btn" href="{{ $csvRoute }}">
            <svg class="i" aria-hidden="true"><use href="#i-file" /></svg>
            <span>CSV</span>
        </a>
    @endif
</div>
