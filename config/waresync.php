<?php

return [
    // Pendaftaran mandiri. Default MATI: sesuai PRD, akun dikelola Admin lewat menu Pengguna.
    // Nyalakan dengan WARESYNC_REGISTRATION=true di .env (lalu php artisan config:clear).
    'registration' => (bool) env('WARESYNC_REGISTRATION', false),
];
