<?php

foreach ([
    'f:\\UKK\\UKK_PengaduanSekolah\\resources\\views\\admin\\reports\\index.blade.php',
    'f:\\UKK\\UKK_PengaduanSekolah\\resources\\views\\petugas\\reports\\index.blade.php',
] as $file) {
    $content = file_get_contents($file);
    $comment = strpos($content, 'DataTables was removed');
    echo $file . ' comment=' . $comment . PHP_EOL;
    if ($comment !== false) {
        $prefix = substr($content, 0, $comment);
        $start = strrpos($prefix, '@push');
        $end = strpos($content, '@endpush', $comment);
        echo ' start=' . $start . ' end=' . $end . PHP_EOL;
        if ($start !== false && $end !== false) {
            $content = substr($content, 0, $start) . substr($content, $end + strlen('@endpush'));
            file_put_contents($file, $content);
        }
    }
}
