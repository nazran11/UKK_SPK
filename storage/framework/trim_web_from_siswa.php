<?php

$file = 'F:\\UKK\\UKK_PengaduanSekolah\\routes\\web.php';
$content = file_get_contents($file);
$marker = "require __DIR__.'/siswa.php';";
$position = strpos($content, $marker);

if ($position !== false) {
    $content = substr($content, 0, $position + strlen($marker)) . PHP_EOL;
    file_put_contents($file, $content);
}
