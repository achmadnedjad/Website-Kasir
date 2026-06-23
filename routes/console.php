<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about-pos', function () {
    $this->info('Sistem Informasi Kasir siap digunakan.');
})->purpose('Menampilkan info aplikasi POS');
