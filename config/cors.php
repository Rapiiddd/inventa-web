<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'], // Mengizinkan semua method HTTP (GET, POST, PUT, DELETE, dll)

    'allowed_origins' => ['*'], // Mengizinkan akses dari domain/origin mana saja (aman untuk Flutter Mobile/Emulator)

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'], // Mengizinkan semua header (termasuk Authorization, Content-Type, Accept)

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true, // Wajib bernilai true jika menggunakan Sanctum/Cookies

];
