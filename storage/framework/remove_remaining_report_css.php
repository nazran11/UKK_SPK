<?php

$files = [
    'resources/views/admin/reports/index.blade.php',
    'resources/views/petugas/reports/index.blade.php',
];

foreach ($files as $file) {
    $content = file_get_contents($file);
    $content = preg_replace('/@push\(\x27scripts\x27\).*?@endpush/s', '', $content);
    file_put_contents($file, $content);

    $lines = file($file);
    $kept = [];

    foreach ($lines as $line) {
        if (str_contains($line, 'table.dataTable')
            || str_contains($line, 'report-dt')
            || str_contains($line, 'DataTable')
            || str_contains($line, 'jQuery')
            || str_contains($line, 'buttons.')
            || str_contains($line, 'DataTables was removed')) {
            continue;
        }

        $kept[] = $line;
    }

    file_put_contents($file, implode('', $kept));
}
