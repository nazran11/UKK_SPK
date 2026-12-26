<?php

$files = [
    'resources/views/admin/reports/index.blade.php',
    'resources/views/admin/reports/summary.blade.php',
    'resources/views/petugas/reports/index.blade.php',
];

foreach ($files as $file) {
    $content = file_get_contents($file);
    $content = preg_replace('/@push\(\x27scripts\x27\).*?@endpush/s', '', $content);
    file_put_contents($file, $content);
}
