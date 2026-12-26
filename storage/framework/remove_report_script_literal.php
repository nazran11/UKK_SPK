<?php

$files = [
    'resources/views/admin/reports/index.blade.php',
    'resources/views/petugas/reports/index.blade.php',
];

foreach ($files as $file) {
    $content = file_get_contents($file);
    $startMarker = '@push(' . chr(39) . 'scripts' . chr(39) . ')';
    $endMarker = '@endpush';
    $start = strpos($content, $startMarker);

    if ($start !== false) {
        $end = strpos($content, $endMarker, $start);
        if ($end !== false) {
            $content = substr($content, 0, $start) . substr($content, $end + strlen($endMarker));
        }
    }

    file_put_contents($file, $content);
}
