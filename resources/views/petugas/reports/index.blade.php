@extends('layouts.app')
@section('title','Laporan Penanganan')
@section('role','petugas')
@section('role_label','Petugas')
@section('crumb','Laporan')
@section('initial', substr(Auth::user()->nama ?? Auth::user()->username, 0, 1))
@section('name', Auth::user()->nama ?? Auth::user()->username)
@push('styles')
<link rel="stylesheet" href="{{ asset('css/master.css') }}">
<link rel="stylesheet" href="{{ asset('css/report-filter.css') }}">
<link rel="stylesheet" href="{{ asset('css/report-layout.css') }}">

<style>
.report-table-card table { min-width: 980px; }
.report-table-card th, .report-table-card td { white-space: normal; overflow-wrap: anywhere; }
.report-page .report-kpi{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}.report-table-card{min-width:0;overflow:hidden}.report-table-card .table-responsive{max-width:100%;overflow-x:auto!important;border:1px solid #dde3ea;border-radius:8px}.report-table-card table.dataTable{width:980px!important;min-width:980px!important;table-layout:fixed;margin:0!important;border-collapse:collapse!important}.report-table-card table.dataTable thead th{height:44px;padding:8px 10px!important;background:#f7f9fc!important;color:#344054;font-size:.72rem;font-weight:800;border-right:1px solid #edf0f4;border-bottom:1px solid #dce2e8!important;white-space:normal}.report-table-card table.dataTable tbody td{height:48px;padding:9px 10px!important;font-size:.82rem;vertical-align:middle;border-right:1px solid #f2f4f7;border-bottom:1px solid #edf0f4;white-space:normal;overflow-wrap:anywhere}.report-dt-top{display:flex!important;align-items:center!important;justify-content:space-between!important;gap:12px!important;padding-bottom:12px!important}.report-dt-buttons .dt-buttons{display:flex!important;flex-wrap:nowrap!important;gap:6px!important}.report-dt-buttons .dt-button{height:38px!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;padding:0 11px!important}.report-dt-search{margin-left:auto!important}.report-dt-search input{height:38px!important;width:190px!important}.report-dt-bottom{display:flex!important;align-items:center!important;justify-content:space-between!important;min-height:58px!important;border-top:1px solid #edf0f4}@media(max-width:899px){.report-page .report-kpi{grid-template-columns:repeat(2,minmax(0,1fr))}.report-dt-top{align-items:stretch!important;flex-direction:column!important}.report-dt-buttons .dt-buttons{flex-wrap:wrap!important}.report-dt-search{width:100%;margin:0!important}.report-dt-bottom{flex-direction:column!important;gap:8px!important}}@media(max-width:560px){.report-page .report-kpi{grid-template-columns:1fr}.report-dt-buttons .dt-buttons{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr));width:100%}.report-dt-buttons .dt-button{width:100%!important}}
</style>
@endpush
@section('content')
<div class="master-page report-page"><div class="ph"><div><h1>Laporan Penanganan</h1><p>Pengaduan yang ditugaskan kepada akun petugas ini.</p></div></div>
<div class="master-kpi report-kpi"><div class="card"><span>Total laporan</span><b>{{ $stats['total'] }}</b><em>Hasil filter aktif</em></div><div class="card"><span>Dalam progres</span><b>{{ $stats['proses'] }}</b><em>Menunggu penyelesaian</em></div><div class="card"><span>Selesai</span><b>{{ $stats['selesai'] }}</b><em>{{ $stats['persen'] }}% penyelesaian</em></div></div>
<form class="card report-filter report-filter-clean" method="GET" action="{{ route('petugas.reports.index') }}" autocomplete="off"><div class="report-search"><label>Pencarian</label><input class="in" type="search" name="q" value="{{ request('q') }}" placeholder="Nomor, pelapor, lokasi..."></div><div class="report-selects"><div class="fg"><label>Kategori</label><select class="in" name="kategori"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->idkategori }}" @selected(request('kategori')==$category->idkategori)>{{ $category->ket_kategori }}</option>@endforeach</select></div><div class="fg"><label>Status</label><select class="in" name="status"><option value="">Semua status</option>@foreach(['ditugaskan','diproses','dikerjakan','selesai','ditolak'] as $status)<option value="{{ $status }}" @selected(request('status')==$status)>{{ str_replace('_',' ',ucfirst($status)) }}</option>@endforeach</select></div></div><div class="report-dates"><div class="fg"><label>Dari</label><input class="in" type="date" name="dari" value="{{ request('dari') }}"></div><div class="fg"><label>Sampai</label><input class="in" type="date" name="sampai" value="{{ request('sampai') }}"></div></div><div class="fg"><label>Jumlah data</label><select class="in" name="per_page" onchange="this.form.submit()">@foreach([10,25,50,100] as $perPage)<option value="{{ $perPage }}" @selected((int) request('per_page',10)===$perPage)>{{ $perPage }}</option>@endforeach</select></div><div class="mf"><button class="btn" type="submit">Filter</button><a class="btn out" href="{{ route('petugas.reports.index') }}">Reset</a></div></form>
@include('partials.report-export-toolbar', [
    'printRoute' => route('petugas.reports.print', request()->query()),
    'pdfRoute' => route('petugas.reports.pdf', request()->query()),
    'csvRoute' => route('petugas.reports.csv', request()->query()),
])
<div class="card report-table-card"><p class="master-filter-summary">Menampilkan {{ $reports->firstItem() ?: 0 }} sampai {{ $reports->lastItem() ?: 0 }} dari {{ $reports->total() }} laporan</p><div class="tw"><table id="petugas-report-table" class="table table-striped" style="width:100%"><thead><tr><th>No.</th><th>Nomor Pengaduan</th><th>Pelapor</th><th>Kategori</th><th>Lokasi</th><th>Tanggal Pengaduan</th><th>Status Penanganan</th><th>Progres</th><th>Tanggal Selesai</th></tr></thead><tbody>@foreach($reports as $index=>$report)<tr><td>{{ $index+1 }}</td><td>{{ $report->nomor_pengaduan ?: 'PGD-'.$report->idPelaporan }}</td><td>{{ $report->siswa->nama ?? '-' }}</td><td>{{ $report->kategori->ket_kategori ?? '-' }}</td><td>{{ $report->Lokasi ?: '-' }}</td><td>{{ $report->created_at?->format('d/m/Y') ?: '-' }}</td><td>{{ str_replace('_',' ',ucfirst($report->aspirasi->status ?? 'baru')) }}</td><td>{{ $report->aspirasi ? ($report->aspirasi->progress ?? 0).'%' : '-' }}</td><td>{{ $report->aspirasi->completed_at?->format('d/m/Y H:i') ?: '-' }}</td></tr>@endforeach</tbody></table></div>@if($reports->hasPages())<div class="master-pagination">{{ $reports->links() }}</div>@endif</div>
@endsection
{{-- Legacy DataTables implementation intentionally removed.
<script>
/*
function renderReportPagination(dt){
 const paging=document.querySelector('.report-dt-paging');
 if(!paging)return;
 const info=dt.page.info();
 paging.innerHTML='';
 const controls=document.createElement('div');
 controls.className='report-page-controls';
 const addButton=function(label,page,active,disabled){
  const element=document.createElement(disabled?'span':'button');
  element.className='report-page-btn'+(active?' active':'')+(disabled?' disabled':'');
  element.setAttribute('aria-label',label==='previous'?'Halaman sebelumnya':label==='next'?'Halaman berikutnya':'Ke halaman '+(page+1));
  if(disabled)element.setAttribute('aria-disabled','true');
  element.innerHTML=label==='previous'?'<svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg>':label==='next'?'<svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg>':String(page+1);
  if(label==='previous'){element.classList.add('previous');if(!disabled)element.addEventListener('click',()=>dt.page('previous').draw(false));}
  else if(label==='next'){element.classList.add('next');if(!disabled)element.addEventListener('click',()=>dt.page('next').draw(false));}
  else element.addEventListener('click',()=>dt.page(page).draw(false));
  controls.appendChild(element);
 };
 addButton('previous',info.page-1,false,info.page===0);
 for(let page=0;page<info.pages;page++){
  if(info.pages>7 && page>2 && page<info.pages-3 && page!==info.page)continue;
  addButton('page',page,page===info.page,false);
 }
 addButton('next',info.page+1,false,info.page>=info.pages-1);
 paging.appendChild(controls);
}
setTimeout(function(){if(!window.jQuery||!jQuery.fn.DataTable||jQuery('#petugas-report-table').hasClass('dataTable'))return;const table=jQuery('#petugas-report-table').DataTable({responsive:false,scrollX:true,autoWidth:false,columnDefs:[{targets:0,width:'48px',className:'dt-body-center dt-head-center'},{targets:1,width:'150px',className:'nowrap-col'},{targets:2,width:'120px'},{targets:3,width:'110px'},{targets:4,width:'150px'},{targets:5,width:'105px',className:'nowrap-col dt-body-center'},{targets:6,width:'145px',className:'nowrap-col dt-body-center'},{targets:7,width:'75px',className:'nowrap-col dt-body-center'},{targets:8,width:'150px',className:'nowrap-col dt-body-center'}],pageLength:10,lengthMenu:[[10,25,50,100,-1],[10,25,50,100,'Semua']],order:[[5,'desc']],dom:"<'report-dt-top'<'report-dt-buttons'B><'report-dt-search'f>><'table-responsive't><'report-dt-bottom'<'report-dt-info'i><'report-dt-paging'p>>",language:{search:'Cari:',lengthMenu:'Tampilkan _MENU_ data',info:'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',infoEmpty:'Tidak ada data',zeroRecords:'Data tidak ditemukan',paginate:{first:'‹‹',last:'››',next:'›','previous':'‹'}},buttons:[{extend:'copyHtml5',text:'Copy',title:'Laporan Penanganan'},{extend:'excelHtml5',text:'Excel',title:'Laporan Penanganan Petugas',filename:'laporan_penanganan_petugas_'+new Date().toISOString().slice(0,10),messageTop:'Tanggal cetak: '+new Date().toLocaleDateString('id-ID')},{extend:'csvHtml5',text:'CSV',title:'Laporan Penanganan',filename:'laporan_penanganan_petugas_'+new Date().toISOString().slice(0,10),bom:true},{extend:'pdfHtml5',text:'PDF',title:'Laporan Penanganan - Petugas',filename:'laporan_penanganan_petugas_'+new Date().toISOString().slice(0,10),orientation:'landscape',pageSize:'A4',messageTop:'Tanggal cetak: '+new Date().toLocaleDateString('id-ID')},{extend:'print',text:'Print',title:'Laporan Penanganan - Petugas',messageTop:'Tanggal cetak: '+new Date().toLocaleDateString('id-ID')},{extend:'colvis',text:'Kolom'}, {text:'<span class="dt-button-label"><svg class="i" aria-hidden="true"><use href="#i-db"/></svg><span>JSON</span></span>',action:function(e,dt){const data=dt.buttons.exportData({columns:':visible'});const blob=new Blob([JSON.stringify({title:'Laporan Penanganan - Petugas',generated_at:new Date().toISOString(),columns:data.header,data:data.body},null,2)],{type:'application/json'});const link=document.createElement('a');link.href=URL.createObjectURL(blob);link.download='laporan_penanganan_petugas_'+new Date().toISOString().slice(0,10)+'.json';link.click();URL.revokeObjectURL(link.href);}}]});});
const iconMap={copy:'i-search',excel:'i-file',csv:'i-file',pdf:'i-file',print:'i-print',colvis:'i-db'};
Object.keys(iconMap).forEach(function(kind){
 const button=document.querySelector('.buttons-'+kind);
 if(!button)return;
 const label=button.textContent.trim();
 button.innerHTML='<span class="dt-button-label"><svg class="i" aria-hidden="true"><use href="#'+iconMap[kind]+'"/></svg><span>'+label+'</span></span>';
});
const jsonButton=[...document.querySelectorAll('.dt-button')].find(function(button){return button.textContent.trim()==='JSON';});
if(jsonButton){jsonButton.innerHTML='<span class="dt-button-label"><svg class="i" aria-hidden="true"><use href="#i-db"/></svg><span>JSON</span></span>';}

*/
</script>
--}}
