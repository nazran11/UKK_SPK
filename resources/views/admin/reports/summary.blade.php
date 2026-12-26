@extends('layouts.app')
@section('title', $reportTitle)
@section('role', 'admin')
@section('role_label', 'Admin')
@section('crumb', 'Laporan / ' . $reportTitle)
@section('initial', substr(Auth::user()->nama ?? Auth::user()->username, 0, 1))
@section('name', Auth::user()->nama ?? Auth::user()->username)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/master.css') }}">
    <link rel="stylesheet" href="{{ asset('css/report-filter.css') }}">
    <link rel="stylesheet" href="{{ asset('css/report-layout.css') }}">
@endpush

@section('content')
<div class="master-page report-page">
    <div class="ph"><div><h1>{{ $reportTitle }}</h1><p>{{ $reportDescription }}</p></div></div>
    <div class="master-kpi report-kpi report-kpi-compact">
        @foreach ($stats as $stat)
            <div class="card"><span>{{ $stat['label'] }}</span><b>{{ number_format((int) $stat['value'], 0, ',', '.') }}</b><em>Data aktual</em></div>
        @endforeach
    </div>
    @php
        $dateFields = collect($filterFields)->where('type', 'date')->values();
        $selectFields = collect($filterFields)->where('type', 'select')->values();
    @endphp
    <form class="card report-filter report-filter-clean summary-report-filter {{ $selectFields->isEmpty() ? 'summary-report-dates-only' : '' }}" method="GET" action="{{ $filterAction }}" autocomplete="off">
        @if ($dateFields->isNotEmpty())
            <div class="report-dates">
                @foreach ($dateFields as $field)
                    <div class="fg"><label>{{ $field['label'] }}</label><input class="in" type="date" name="{{ $field['name'] }}" value="{{ request($field['name']) }}"></div>
                @endforeach
            </div>
        @endif
        @if ($selectFields->isNotEmpty())
            <div class="report-selects">
                @foreach ($selectFields as $field)
                    <div class="fg"><label>{{ $field['label'] }}</label>
                        <select class="in" name="{{ $field['name'] }}">
                            <option value="">Semua {{ strtolower($field['label']) }}</option>
                            @foreach ($field['options'] as $option)
                                <option value="{{ $option['value'] }}" @selected(request($field['name']) == $option['value'])>{{ $option['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                @endforeach
            </div>
        @endif
        <div class="fg"><label>Jumlah data</label><select class="in" name="per_page" onchange="this.form.submit()">@foreach([10,25,50,100] as $perPage)<option value="{{ $perPage }}" @selected((int) request('per_page',10)===$perPage)>{{ $perPage }}</option>@endforeach</select></div>
        <div class="mf"><button class="btn" type="submit">Filter</button><a class="btn out" href="{{ $filterAction }}">Reset</a></div>
    </form>
    @php
        $printRoute = null;
        $pdfRoute = null;
        $csvRoute = null;
        if (($reportTitle ?? '') === 'Laporan Penanganan Pengaduan') {
            $printRoute = route('admin.reports.print', request()->query());
            $pdfRoute = route('admin.reports.pdf.penanganan', request()->query());
            $csvRoute = route('admin.reports.csv.penanganan', request()->query());
        } elseif (($reportTitle ?? '') === 'Laporan Kinerja Petugas') {
            $pdfRoute = route('admin.reports.pdf.kinerja', request()->query());
            $csvRoute = route('admin.reports.csv.kinerja', request()->query());
        } elseif (($reportTitle ?? '') === 'Laporan Kerusakan Sarana') {
            $pdfRoute = route('admin.reports.pdf.kerusakan', request()->query());
            $csvRoute = route('admin.reports.csv.kerusakan', request()->query());
        }
    @endphp
    @include('partials.report-export-toolbar', compact('printRoute', 'pdfRoute', 'csvRoute'))
    <div class="card report-table-card">
        @if(isset($paginator))<p class="master-filter-summary">Menampilkan {{ $paginator->firstItem() ?: 0 }} sampai {{ $paginator->lastItem() ?: 0 }} dari {{ $paginator->total() }} laporan</p>@endif
        <div class="tw">
        <table id="admin-report-summary-table" class="table table-striped" style="width:100%">
            <thead><tr><th>No.</th>@foreach ($columns as $column)<th class="{{ ($column['key'] ?? '') === 'printUrl' ? 'c report-action-column no-export' : '' }}">{{ $column['label'] }}</th>@endforeach</tr></thead>
            <tbody>
                @forelse ($rows as $index => $row)
                    <tr><td>{{ $index + 1 }}</td>@foreach ($columns as $column)<td class="{{ ($column['key'] ?? '') === 'printUrl' ? 'c report-action-column no-export' : '' }}">@if(($column['key'] ?? '') === 'printUrl' && !empty($row['printUrl']))<a class="master-icon-btn master-view report-print-action" href="{{ $row['printUrl'] }}" target="_blank" rel="noopener" title="Cetak surat laporan" aria-label="Cetak surat laporan"><svg class="i"><use href="#i-print"/></svg></a>@elseif(($column['key'] ?? '') === 'printUrl')-@else{{ $row[$column['key']] ?? '-' }}@endif</td>@endforeach</tr>
                @empty
                @endforelse
            </tbody>
        </table>
        </div>
        @if(isset($paginator) && $paginator->hasPages())<div class="master-pagination">{{ $paginator->links() }}</div>@endif
    </div>
</div>
@endsection

