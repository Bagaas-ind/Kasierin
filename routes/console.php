<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('kasierin:about', function () {
    $this->comment('Kasierin — Kelola Toko, Lebih Mudah.');
})->purpose('Display Kasierin project information');
