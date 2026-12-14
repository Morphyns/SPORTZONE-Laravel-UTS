<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('sportzone:info', function () {
    $this->comment('SPORTZONE - Praktikum Laravel Bab 1 sampai 7');
})->purpose('Menampilkan informasi proyek SPORTZONE');
