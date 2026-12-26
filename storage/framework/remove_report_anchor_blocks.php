<?php

foreach ([
    'resources/views/admin/reports/index.blade.php',
    'resources/views/petugas/reports/index.blade.php',
] as $file) {
    $content = file_get_contents($file);
    $comment = strpos($content, 'DataTables was removed');
    if ($comment !== false) {
        $prefix = substr($content, 0, $comment);
        $start = strrpos($prefix, '@push');
        $end = strpos($content, '@endpush', $comment);
        if ($start !== false && $end !== false) {
            $content = substr($content, 0, $start) . substr($content, $end + strlen('@endpush'));
            file_put_contents($file, $content);
        }
    }
}
