<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Sisa stok dikosongkan setelah outlet tutup supaya besok diisi lewat stok masuk.
Schedule::command('stock:reset-daily')->everyFiveMinutes();
