<?php

use App\Services\Midtrans\PaymentService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('pesanan:kedaluwarsa', function (PaymentService $payments) {
    $n = $payments->kedaluwarsakanYangLewat();
    $this->info("{$n} pesanan kedaluwarsa diproses.");
})->purpose('Kedaluwarsakan pesanan yang belum dibayar & kembalikan stok');

Schedule::command('pesanan:kedaluwarsa')->everyFiveMinutes()->withoutOverlapping();
