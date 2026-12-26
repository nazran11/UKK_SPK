<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        @page { size: A4 landscape; margin: 12mm; }
        body { margin: 0; color: #1f2937; font-family: "DejaVu Sans", Arial, sans-serif; font-size: 9px; }
        h1 { margin: 0 0 4px; font-size: 16px; }
        .meta { margin: 0 0 12px; color: #64748b; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { border: 1px solid #dbe3ea; padding: 6px; vertical-align: top; overflow-wrap: anywhere; }
        th { background: #f7f9fc; color: #344054; text-align: left; }
        tr:nth-child(even) td { background: #fafbfc; }
        .footer { margin-top: 10px; text-align: right; color: #64748b; }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <p class="meta">SMK TI Pembangunan Cimahi | Periode: {{ $period }} | Dicetak: {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('j F Y, H.i') }} WIB</p>
    <table>
        <thead>
            <tr>@foreach($columns as $column)<th>{{ $column }}</th>@endforeach</tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>@foreach($row as $value)<td>{{ $value }}</td>@endforeach</tr>
            @empty
                <tr><td colspan="{{ count($columns) }}">Tidak ada data pada filter laporan ini.</td></tr>
            @endforelse
        </tbody>
    </table>
    <p class="footer">Total data: {{ count($rows) }}</p>
</body>
</html>
