<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class IdGenerator
{
    public static function sequential(string $table, string $column, string $prefix, int $pad = 3): string
    {
        $last = DB::table($table)
            ->where($column, 'like', $prefix.'%')
            ->orderByDesc($column)
            ->value($column);

        $nextNumber = 1;
        if ($last) {
            $numericPart = preg_replace('/\D/', '', substr($last, strlen($prefix)));
            if ($numericPart !== '') {
                $nextNumber = ((int) $numericPart) + 1;
            }
        }

        do {
            $candidate = $prefix.str_pad((string) $nextNumber, $pad, '0', STR_PAD_LEFT);
            $exists = DB::table($table)->where($column, $candidate)->exists();
            $nextNumber++;
        } while ($exists);

        return $candidate;
    }

    public static function dated(string $table, string $column, string $prefix, int $pad = 3): string
    {
        $datePrefix = $prefix.'-'.now()->format('dmy').'-';

        return self::sequential($table, $column, $datePrefix, $pad);
    }
}
