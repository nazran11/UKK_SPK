<?php

$path = dirname(__DIR__, 2) . '/storage/app/public/images/pengaduan/aAIAyyHIzq4VcVEQgOWvsjXbrOWvVB7ODPTuLyiO.png';
$bytes = file_get_contents($path);
$pngSignature = "\x89PNG\r\n\x1a\n";

if ($bytes === false) {
    fwrite(STDERR, "The target file could not be read.\n");
    exit(1);
}

echo 'PNG_PREFIX_BEFORE=' . bin2hex(substr($bytes, 0, 8)) . PHP_EOL;

if (str_starts_with($bytes, $pngSignature)) {
    echo "The target PNG signature is already valid; file unchanged.\n";
    exit(0);
}

if (!str_starts_with($bytes, "\n" . $pngSignature)) {
    fwrite(STDERR, "The target file has an unexpected signature; file unchanged.\n");
    exit(1);
}

$correctedBytes = substr($bytes, 1);
if (substr($correctedBytes, 0, 8) !== $pngSignature) {
    fwrite(STDERR, "The corrected PNG signature did not validate.\n");
    exit(1);
}

if (file_put_contents($path, $correctedBytes, LOCK_EX) !== strlen($correctedBytes)) {
    fwrite(STDERR, "The corrected image could not be written completely.\n");
    exit(1);
}

echo 'PNG_PREFIX=' . bin2hex(substr(file_get_contents($path), 0, 8)) . PHP_EOL;