<?php

foreach ([
    'resources/views/admin/reports/index.blade.php',
    'resources/views/petugas/reports/index.blade.php',
] as $file) {
    $content = file_get_contents($file);
    $startMarker = '@push(' . chr(39) . 'scripts' . chr(39) . ')';
    $start = strpos($content, $startMarker);
    $end = $start === false ? false : strpos($content, '@endpush', $start);
    echo $file . ' start=' . $start . ' end=' . $end . PHP_EOL;

    if ($start !== false && $end !== false) {
        $content = substr($content, 0, $start) . substr($content, $end + strlen('@endpush'));
        file_put_contents($file, $content);
    }
}
