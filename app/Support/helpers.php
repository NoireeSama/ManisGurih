<?php

use Illuminate\Support\Carbon;

if (! function_exists('rupiah')) {
    function rupiah(float|int|string|null $nilai): string
    {
        return 'Rp ' . number_format((float) $nilai, 0, ',', '.');
    }
}

if (! function_exists('tgl')) {
    function tgl(Carbon|string|null $tanggal, string $format = 'd F Y'): string
    {
        if (! $tanggal) {
            return '-';
        }

        return Carbon::parse($tanggal)->translatedFormat($format);
    }
}

if (! function_exists('angka')) {
    function angka(float|int|string|null $nilai, int $desimal = 2): string
    {
        $s = number_format((float) $nilai, $desimal, ',', '.');

        return str_contains($s, ',') ? rtrim(rtrim($s, '0'), ',') : $s;
    }
}
