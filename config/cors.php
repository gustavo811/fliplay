<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Mengatur izin akses lintas origin antara frontend production (misal Vercel /
    | Netlify / Cloudflare Pages) dengan backend API production (Railway / Render).
    | Diatur melalui environment variable CORS_ALLOWED_ORIGINS (dipisah koma).
    | Termasuk path 'storage/*' agar aset gambar yang diunggah dapat diakses client.
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie', 'storage/*', 'up'],

    'allowed_methods' => ['*'],

    'allowed_origins' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('CORS_ALLOWED_ORIGINS', '*'))
    ))),

    'allowed_origins_patterns' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('CORS_ALLOWED_ORIGINS_PATTERNS', ''))
    ))),

    'allowed_headers' => ['*'],

    'exposed_headers' => ['Authorization'],

    'max_age' => 86400,

    'supports_credentials' => (bool) env('CORS_SUPPORTS_CREDENTIALS', false),

];
