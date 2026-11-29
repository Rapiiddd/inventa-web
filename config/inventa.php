<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Titik Lokasi & Radius Validasi GPS Pengembalian Alat
    |--------------------------------------------------------------------------
    | Default: Gedung PKM Politeknik Negeri Semarang (-7.0521, 110.4356)
    | dengan radius toleransi 200 meter. Dapat diubah lewat .env.
    */
    'pengembalian_lat' => (float) env('PENGEMBALIAN_LAT', -7.0521),
    'pengembalian_lng' => (float) env('PENGEMBALIAN_LNG', 110.4356),
    'pengembalian_radius_meter' => (int) env('PENGEMBALIAN_RADIUS_METER', 200),
];
