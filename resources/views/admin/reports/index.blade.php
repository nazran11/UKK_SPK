@extends('layouts.app')
@section('title', 'Laporan Pengaduan')
@section('role', 'admin')
@section('role_label', 'Admin')
@section('crumb', 'Laporan')
@section('initial', substr(Auth::user()->nama ?? Auth::user()->username, 0, 1))
@section('name', Auth::user()->nama ?? Auth::user()->username)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/master.css') }}">
    <link rel="stylesheet" href="{{ asset('css/report-filter.css') }}">
    <link rel="stylesheet" href="{{ asset('css/report-layout.css') }}">
    <style>
        .report-page .report-kpi { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; }
        .report-page .report-kpi .card { min-height:108px; box-sizing:border-box; }
        .report-page form.report-filter-clean { width:100%; box-sizing:border-box; }
        .report-table-card { min-width:0; overflow:hidden; }
        .report-table-card table { min-width: 1450px; }
        .report-table-card th, .report-table-card td { white-space: normal; overflow-wrap: anywhere; }
        @media(max-width:899px){.report-page .report-kpi{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media(max-width:560px){.report-page .report-kpi{grid-template-columns:1fr}.report-table-card{padding:10px!important}}
    </style>
@endpush

@section('content')
    <div class="master-page report-page">
        <div class="ph">
            <div>
                <h1>Laporan Pengaduan</h1>
                <p>Data pengaduan aktual dari seluruh aplikasi.</p>
            </div>
        </div>
        <div class="master-kpi report-kpi">
            <div class="card"><span>Total laporan</span><b>{{ $stats['total'] }}</b><em>Seluruh hasil filter</em></div>
            <div class="card"><span>Baru</span><b>{{ $stats['baru'] }}</b><em>Menunggu tindak lanjut</em></div>
            <div class="card"><span>Diproses</span><b>{{ $stats['proses'] }}</b><em>Dalam penanganan</em></div>
            <div class="card"><span>Selesai</span><b>{{ $stats['selesai'] }}</b><em>{{ $stats['persen'] }}% penyelesaian</em></div>
        </div>
        <form class="card report-filter report-filter-clean report-filter-index" method="GET" action="{{ route('admin.reports.index') }}" autocomplete="off">
            <div class="report-search"><label>Pencarian</label><input class="in" type="search" name="q" value="{{ request('q') }}" placeholder="Nomor, pelapor, judul, lokasi..."></div>
            <div class="fg"><label>Kategori</label><select class="in" name="kategori"><option value="">Semua kategori</option>@foreach ($categories as $category)<option value="{{ $category->idkategori }}" @selected(request('kategori') == $category->idkategori)>{{ $category->ket_kategori }}</option>@endforeach</select></div>
            <div class="fg"><label>Status</label><select class="in" name="status"><option value="">Semua status</option>@foreach (['baru', 'menunggu_verifikasi', 'menunggu_penugasan', 'ditugaskan', 'diproses', 'dikerjakan', 'selesai', 'ditolak'] as $status)<option value="{{ $status }}" @selected(request('status') == $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>@endforeach</select></div>
            <div class="fg report-location"><label>Lokasi</label><select class="in" name="lokasi"><option value="">Semua lokasi</option>@foreach ($locations as $location)<option value="{{ $location->id_lokasi }}" @selected(request('lokasi') == $location->id_lokasi)>{{ $location->nama_lokasi }}</option>@endforeach</select></div>
            <div class="report-dates">
                <div class="fg"><label>Dari</label><input class="in" type="date" name="dari" value="{{ request('dari') }}"></div>
                <div class="fg"><label>Sampai</label><input class="in" type="date" name="sampai" value="{{ request('sampai') }}"></div>
            </div>
            <div class="fg"><label>Jumlah data</label><select class="in" name="per_page" onchange="this.form.submit()">@foreach([10,25,50,100] as $perPage)<option value="{{ $perPage }}" @selected((int) request('per_page',10)===$perPage)>{{ $perPage }}</option>@endforeach</select></div>
            <div class="mf"><button class="btn" type="submit">Filter</button><a class="btn out" href="{{ route('admin.reports.index') }}">Reset</a></div>
        </form>
        @include('partials.report-export-toolbar', [
            'printRoute' => route('admin.reports.surat', request()->query()),
            'pdfRoute' => route('admin.reports.pdf.pengaduan', request()->query()),
            'csvRoute' => route('admin.reports.csv.pengaduan', request()->query()),
        ])
        <div class="card report-table-card">
            <p class="master-filter-summary">Menampilkan {{ $reports->firstItem() ?: 0 }} sampai {{ $reports->lastItem() ?: 0 }} dari {{ $reports->total() }} laporan</p>
            <div class="tw">
            <table id="admin-report-table" class="table table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Pengaduan</th>
                        <th>Pelapor</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Sarana/Judul</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Petugas</th>
                        <th>Progres</th>
                        <th>Status Penanganan</th>
                        <th>Tanggal Selesai</th>
                        <th class="c report-action-column no-export">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $index => $report)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $report->nomor_pengaduan ?: 'PGD-' . $report->idPelaporan }}</td>
                            <td>{{ $report->siswa->nama ?? '-' }}</td>
                            <td>{{ $report->kategori->ket_kategori ?? '-' }}</td>
                            <td>{{ $report->Lokasi ?: '-' }}</td>
                            <td>{{ $report->judul ?: '-' }}</td>
                            <td>{{ $report->created_at?->format('d/m/Y') ?: '-' }}</td>
                            <td>{{ str_replace('_', ' ', ucfirst($report->aspirasi->status ?? 'baru')) }}</td>
                            <td>{{ $report->aspirasi->petugas->nama ?? '-' }}</td>
                            <td>{{ $report->aspirasi ? ($report->aspirasi->progress ?? 0) . '%' : '-' }}</td>
                            <td>{{ str_replace('_', ' ', ucfirst($report->aspirasi->status ?? 'baru')) }}</td>
                            <td>{{ $report->aspirasi->completed_at?->format('d/m/Y H:i') ?: '-' }}</td>
                            <td class="c report-action-column no-export">
                                <a class="master-icon-btn master-view report-print-action" href="{{ route('admin.reports.surat', ['id' => $report->idPelaporan]) }}" target="_blank" rel="noopener" title="Cetak surat laporan" aria-label="Cetak surat laporan {{ $report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan }}">
                                    <svg class="i"><use href="#i-print" /></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="13"><div class="empty"><b>Tidak ada data laporan</b>Ubah atau reset filter untuk melihat data.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
            </div>
            @if($reports->hasPages())<div class="master-pagination">{{ $reports->links() }}</div>@endif
        </div>
    </div>
@endsection

{{-- Legacy DataTables implementation intentionally removed.
    <script>
        /*
        function renderReportPagination(dt) {
            const paging = document.querySelector('.report-dt-paging');
            if (!paging) return;
            const info = dt.page.info();
            paging.innerHTML = '';
            const controls = document.createElement('div');
            controls.className = 'report-page-controls';
            const addButton = function(label, page, active, disabled) {
                const element = document.createElement(disabled ? 'span' : 'button');
                element.className = 'report-page-btn' + (active ? ' active' : '') + (disabled ? ' disabled' : '');
                element.type = 'button';
                element.setAttribute('aria-label', label);
                if (disabled) element.setAttribute('aria-disabled', 'true');
                element.innerHTML = label === 'previous' ?
                    '<svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg>' : label === 'next' ?
                    '<svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg>' : String(page + 1);
                if (label === 'previous') {
                    element.classList.add('previous');
                    element.disabled = disabled;
                    if (!disabled) element.addEventListener('click', () => dt.page('previous').draw(false));
                } else if (label === 'next') {
                    element.classList.add('next');
                    element.disabled = disabled;
                    if (!disabled) element.addEventListener('click', () => dt.page('next').draw(false));
                } else element.addEventListener('click', () => dt.page(page).draw(false));
                controls.appendChild(element);
            };
            addButton('previous', info.page - 1, false, info.page === 0);
            for (let page = 0; page < info.pages; page++) {
                if (info.pages > 7 && page > 2 && page < info.pages - 3 && page !== info.page) continue;
                addButton('page', page, page === info.page, false);
            }
            addButton('next', info.page + 1, false, info.page >= info.pages - 1);
            paging.appendChild(controls);
        }
        window.addEventListener('DOMContentLoaded', function() {
            if (!window.jQuery || !jQuery.fn.DataTable) return;
            const table = jQuery('#admin-report-table').DataTable({
                responsive: false,
                scrollX: true,
                autoWidth: false,
                stateSave: true,
                pageLength: 10,
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, 'Semua']
                ],
                order: [
                    [6, 'desc']
                ],
                columnDefs: [
                    { targets: 0, width: '48px', className: 'dt-body-center dt-head-center' },
                    { targets: 1, width: '150px', className: 'nowrap-col' },
                    { targets: 2, width: '120px' },
                    { targets: 3, width: '110px' },
                    { targets: 4, width: '150px' },
                    { targets: 5, width: '170px' },
                    { targets: 6, width: '105px', className: 'nowrap-col dt-body-center' },
                    { targets: 7, width: '120px', className: 'nowrap-col dt-body-center' },
                    { targets: 8, width: '130px' },
                    { targets: 9, width: '75px', className: 'nowrap-col dt-body-center' },
                    { targets: 10, width: '145px', className: 'nowrap-col dt-body-center' },
                    { targets: 11, width: '150px', className: 'nowrap-col dt-body-center' },
                    { targets: 12, width: '62px', orderable: false, searchable: false, className: 'no-export dt-body-center dt-head-center' }
                ],
                dom: "<'report-dt-top'<'report-dt-buttons'B><'report-dt-search'f>><'table-responsive't><'report-dt-bottom'<'report-dt-info'i><'report-dt-paging'p>>",
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    zeroRecords: 'Data tidak ditemukan',
                    paginate: {
                        first: '‹‹',
                        last: '››',
                        next: '›',
                        'previous': '‹'
                    }
                },
                buttons: [{
                        extend: 'copyHtml5',
                        text: 'Copy',
                        title: 'Laporan Pengaduan',
                        exportOptions: { columns: ':visible:not(.no-export)' }
                    },
                    {
                        extend: 'excelHtml5',
                        text: 'Excel',
                        title: 'Laporan Pengaduan Admin',
                        filename: 'laporan_pengaduan_admin_' + new Date().toISOString().slice(0, 10),
                        messageTop: 'Tanggal cetak: ' + new Date().toLocaleDateString('id-ID'),
                        exportOptions: { columns: ':visible:not(.no-export)' }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: 'Laporan Pengaduan',
                        filename: 'laporan_pengaduan_admin_' + new Date().toISOString().slice(0, 10),
                        exportOptions: { columns: ':visible:not(.no-export)' },
                        bom: true
                    },
                    {
                        extend: 'pdfHtml5',
                        text: 'PDF',
                        title: 'Laporan Pengaduan - Admin',
                        filename: 'laporan_pengaduan_admin_' + new Date().toISOString().slice(0, 10),
                        orientation: 'landscape',
                        pageSize: 'A4',
                        messageTop: 'Tanggal cetak: ' + new Date().toLocaleDateString('id-ID'),
                        exportOptions: { columns: ':visible:not(.no-export)' }
                    },
                    {
                        extend: 'print',
                        text: 'Print',
                        title: 'Laporan Pengaduan - Admin',
                        messageTop: 'Tanggal cetak: ' + new Date().toLocaleDateString('id-ID'),
                        exportOptions: { columns: ':visible:not(.no-export)' }
                    },
                    {
                        extend: 'colvis',
                        text: 'Kolom',
                        columns: ':not(.no-export)',
                        collectionLayout: 'two-column',
                        popoverTitle: 'Tampilkan kolom',
                        autoClose: true
                    },
                    {
                        text: '<span class="dt-button-label"><svg class="i" aria-hidden="true"><use href="#i-db"/></svg><span>JSON</span></span>',
                        action: function(e, dt) {
                            const data = dt.buttons.exportData({
                                columns: ':visible:not(.no-export)'
                            });
                            const blob = new Blob([JSON.stringify({
                                title: 'Laporan Pengaduan - Admin',
                                generated_at: new Date().toISOString(),
                                columns: data.header,
                                data: data.body
                            }, null, 2)], {
                                type: 'application/json'
                            });
                            const link = document.createElement('a');
                            link.href = URL.createObjectURL(blob);
                            link.download = 'laporan_pengaduan_admin_' + new Date().toISOString()
                                .slice(0, 10) + '.json';
                            link.click();
                            URL.revokeObjectURL(link.href);
                        }
                    }
                ]
            });
            document.addEventListener('click', function (event) {
                if (!event.target.closest('.buttons-columnVisibility')) return;
                setTimeout(function () {
                    document.querySelectorAll('div.dt-button-collection, div.dt-button-background').forEach(function (element) {
                        element.remove();
                    });
                }, 0);
            }, true);
            renderReportPagination(table);
            table.on('draw', function() {
                renderReportPagination(table);
            });
            const iconMap = {
                copy: 'i-search',
                excel: 'i-file',
                csv: 'i-file',
                pdf: 'i-file',
                print: 'i-print',
                colvis: 'i-db'
            };
            Object.keys(iconMap).forEach(function(kind) {
                const button = document.querySelector('.buttons-' + kind);
                if (!button) return;
                const label = button.textContent.trim();
                button.innerHTML =
                    '<span class="dt-button-label"><svg class="i" aria-hidden="true"><use href="#' +
                    iconMap[kind] + '"/></svg><span>' + label + '</span></span>';
            });
            const jsonButton = [...document.querySelectorAll('.dt-button')].find(function(button) {
                return button.textContent.trim() === 'JSON';
            });
            if (jsonButton) {
                jsonButton.innerHTML =
                    '<span class="dt-button-label"><svg class="i" aria-hidden="true"><use href="#i-db"/></svg><span>JSON</span></span>';
            }
        });
        */
    </script>
--}}
