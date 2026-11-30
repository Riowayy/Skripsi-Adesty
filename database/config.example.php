<?php

// Salin ke config.php di root proyek dan isi nilai lokal.
return [
    'host' => '127.0.0.1',
    'port' => 3306,
    'database' => 'berkat_ikhtiar',
    'username' => '',
    'password' => '',
    // URL HTTPS publik root aplikasi, termasuk subfolder jika ada. Nilai kosong menyembunyikan tombol Buka Aplikasi.
    'public_app_url' => '',
    'google_sheets' => [
        'web_app_url' => '',
        'spreadsheet_url' => '',
        'SYNC_TOKEN' => '',
    ],
    'mail' => [
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'encryption' => 'tls',
        'username' => '',
        'password' => '',
        'from_email' => '',
        'from_name' => 'Toko Berkat Ikhtiar',
        'owner_email' => '',
        'cashier_email' => '',
        'order_notifications_enabled' => false,
    ],
];
