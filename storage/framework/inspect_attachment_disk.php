<?php

$basePath = dirname(__DIR__, 2);
require $basePath . '/vendor/autoload.php';
$app = require $basePath . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$relativePath = 'images/pengaduan/aAIAyyHIzq4VcVEQgOWvsjXbrOWvVB7ODPTuLyiO.png';
$disk = Illuminate\Support\Facades\Storage::disk('public');
$bytes = $disk->get($relativePath);

echo json_encode([
    'base_path' => base_path(),
    'storage_path' => storage_path(),
    'disk_root' => config('filesystems.disks.public.root'),
    'disk_file_path' => $disk->path($relativePath),
    'disk_file_size' => strlen($bytes),
    'disk_signature' => bin2hex(substr($bytes, 0, 8)),
], JSON_PRETTY_PRINT) . PHP_EOL;