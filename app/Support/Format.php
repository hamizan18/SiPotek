<?php

namespace App\Support;

use Carbon\Carbon;

class Format
{
    public static function rupiah(float|int|string|null $amount, bool $withPrefix = true): string
    {
        $val = (float) ($amount ?? 0);
        $negative = $val < 0;
        $formatted = number_format(abs($val), 0, ',', '.');
        $prefix = $withPrefix ? 'Rp' : '';

        return ($negative ? '−' : '').$prefix.$formatted;
    }

    public static function tanggal(Carbon|string|null $date, string $format = 'd M Y'): string
    {
        if (! $date) {
            return '—';
        }

        return Carbon::parse($date)->locale('id')->translatedFormat($format);
    }

    public static function tanggalWaktu(Carbon|string|null $date): string
    {
        if (! $date) {
            return '—';
        }

        return Carbon::parse($date)->locale('id')->translatedFormat('d M Y, H.i').' WIB';
    }

    public static function golonganBadgeClass(string $golongan): string
    {
        return match ($golongan) {
            'Bebas' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
            'Bebas Terbatas' => 'bg-teal-50 text-teal-700 border border-teal-200',
            'Keras' => 'bg-red-50 text-red-700 border border-red-200',
            'Psikotropika' => 'bg-amber-50 text-amber-800 border border-amber-200',
            'Narkotika' => 'bg-rose-100 text-rose-800 border border-rose-300',
            default => 'bg-gray-100 text-gray-700',
        };
    }
}
