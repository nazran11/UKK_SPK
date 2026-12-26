<?php

$file = 'f:\\UKK\\UKK_PengaduanSekolah\\routes\\web.php';
$content = file_get_contents($file);
$marker = "Route::post('/logout'";
echo 'marker=' . $marker . PHP_EOL;
echo 'position=' . var_export(strpos($content, $marker), true) . PHP_EOL;
