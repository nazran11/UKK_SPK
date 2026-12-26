<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class UrlGambar
{
    public static function lampiran(?string $jalurFile, ?string $alamatUrl): ?string
    {
        if ($jalurFile && Storage::disk('public')->exists($jalurFile)) {
            return route('lampiran.show', ['path' => $jalurFile]);
        }

        return self::urlEksternal($alamatUrl);
    }

    private static function urlEksternal(?string $url): ?string
    {
        if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https'], true) ? $url : null;
    }
}