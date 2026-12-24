<?php

namespace App\Support;

use Carbon\CarbonInterface;

class FormatHelper
{
    public static function angka(float|int|string|null $nilai): string
    {
        if ($nilai === null || $nilai === '') {
            return '0';
        }

        $num = (float) $nilai;
        if (fmod($num, 1.0) == 0.0) {
            return number_format($num, 0, ',', '.');
        }

        return rtrim(rtrim(number_format($num, 2, ',', '.'), '0'), ',');
    }

    public static function rupiah(float|int|string|null $nilai): string
    {
        return 'Rp ' . number_format((float) ($nilai ?? 0), 0, ',', '.');
    }

    public static function tanggal(?CarbonInterface $tanggal): string
    {
        if (! $tanggal) {
            return '-';
        }

        return $tanggal->locale('id')->translatedFormat('d M Y');
    }

    public static function waktu(?CarbonInterface $waktu): string
    {
        if (! $waktu) {
            return '-';
        }

        return $waktu->locale('id')->translatedFormat('d M Y H.i');
    }
}
