<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Akun Pengelola Awal (Seeder)
    |--------------------------------------------------------------------------
    |
    | Kredensial akun Admin dan Editor dibaca dari environment variables agar
    | tidak ada password yang disimpan di dalam source code.
    |
    */

    'seed' => [
        'admin' => [
            'name' => env('PMB_ADMIN_NAME', 'Administrator PMB'),
            'email' => env('PMB_ADMIN_EMAIL'),
            'password' => env('PMB_ADMIN_PASSWORD'),
        ],
        'editor' => [
            'name' => env('PMB_EDITOR_NAME', 'Editor PMB'),
            'email' => env('PMB_EDITOR_EMAIL'),
            'password' => env('PMB_EDITOR_PASSWORD'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Disk Penyimpanan Gambar Konten
    |--------------------------------------------------------------------------
    |
    | Lokal menggunakan disk "public". Pada deployment produksi, atur
    | PMB_UPLOAD_DISK=s3 dengan kredensial Supabase Storage melalui environment.
    |
    */

    'upload_disk' => env('PMB_UPLOAD_DISK', 'public'),
];
