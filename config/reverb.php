<?php

return [
    'default' => env('REVERB_SERVER', 'reverb'),

    'scaling' => [
        'enabled' => false,
        'channel' => 'reverb',
        'server' => [],
    ],

    'servers' => [
        'reverb' => [
            'host' => env('REVERB_SERVER_HOST', '0.0.0.0'),
            'port' => env('REVERB_SERVER_PORT', 8080),
            'path' => env('REVERB_SERVER_PATH', ''),
            'hostname' => env('REVERB_HOST'),
            'options' => ['tls' => []],
            'max_request_size' => 10000,
            'pulse_ingest_interval' => 15,
            'telescope_ingest_interval' => 15,
            'scaling' => [
                'enabled' => false,
                'channel' => 'reverb',
                'server' => [],
            ],
            'ping_interval' => 30,
            'activity_timeout' => 60,
            'max_message_size' => 10000,
        ],
    ],

    'apps' => [
        'provider' => 'config',
        'apps' => [[
            'key' => env('REVERB_APP_KEY', 'pengaduan-key'),
            'secret' => env('REVERB_APP_SECRET', 'pengaduan-secret'),
            'app_id' => env('REVERB_APP_ID', 'pengaduan-app'),
            'options' => [
                'host' => env('REVERB_HOST', '127.0.0.1'),
                'port' => env('REVERB_PORT', 8080),
                'scheme' => env('REVERB_SCHEME', 'http'),
            ],
            'allowed_origins' => ['*'],
            'ping_interval' => 30,
            'activity_timeout' => 60,
            'max_message_size' => 10000,
        ]],
    ],
];
