<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Penanganan Pengaduan</title>
    <style>
        @page { size: A4 landscape; margin: 12mm; }
        * { box-sizing: border-box; }
        body { margin: 0; color: #1f2937; font-family: Arial, sans-serif; font-size: 11px; }
        .toolbar { display: flex; justify-content: flex-end; gap: 8px; padding: 10px 14px; border-bottom: 1px solid #e5e7eb; }
        .toolbar button { border: 1px solid #b45309; background: #b45309; color: #fff; border-radius: 6px; padding: 8px 14px; cursor: pointer; }
        main { padding: 16px; }
        h1 { margin: 0 0 4px; font-size: 18px; }
        .subtitle { margin: 0 0 14px; color: #64748b; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { border: 1px solid #dbe3ea; padding: 7px 8px; vertical-align: top; overflow-wrap: anywhere; }
        th { background: #f7f9fc; color: #344054; text-align: left; }
        tr:nth-child(even) td { background: #fafbfc; }
        .footer { margin-top: 12px; color: #64748b; }
        @media print { .toolbar { display: none; } main { padding: 0; } }
    </style>
</head>
<body>
    <div class="toolbar no-print"><button type="button" onclick="window.print()">Cetak laporan</button></div>
    <main>
        <h1>Laporan Penanganan Pengaduan</h1>
        <p class="subtitle">Dicetak: {{ $tanggalCetak }}</p>
        <table>
            <thead>
                <tr>
                    <th style="width:44px">No.</th>
                    <th>Nomor</th>
                    <th>Pelapor</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th style="width:70px">Progres</th>
                    <th>Tanggal Selesai</th>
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
                        <td>{{ $report->created_at?->format('d/m/Y') ?: '-' }}</td>
                        <td>{{ str_replace('_', ' ', ucfirst($report->aspirasi->status ?? 'baru')) }}</td>
                        <td>{{ $report->aspirasi ? ($report->aspirasi->progress ?? 0) . '%' : '-' }}</td>
                        <td>{{ $report->aspirasi->completed_at?->format('d/m/Y H:i') ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9">Tidak ada data pada filter laporan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
        <p class="footer">Total data: {{ $reports->count() }}</p>
    </main>
</body>
</html>
