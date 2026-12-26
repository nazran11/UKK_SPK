<?php

$file = 'routes/web.php';
$content = file_get_contents($file);
$tailMarker = "Route::post('/logout'";
$tailPosition = strpos($content, $tailMarker);

if ($tailPosition !== false) {
    $content = substr($content, 0, $tailPosition);
    file_put_contents($file, rtrim($content) . PHP_EOL);
}
