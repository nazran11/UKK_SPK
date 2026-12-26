<?php

namespace App\Helpers;

use App\Models\LogActivity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class LogHelper
{
    public function __construct()
    {
    }

    public static function record(string $subject): void
    {
        $request = Request::instance();

        LogActivity::create([
            'user_id' => Auth::id(),
            'subject' => $subject,
            'url' => substr($request->fullUrl(), 0, 2048),
            'method' => strtoupper($request->method()),
            'ip_address' => $request->ip(),
            'agent' => substr((string) $request->userAgent(), 0, 1000),
        ]);
    }
}
