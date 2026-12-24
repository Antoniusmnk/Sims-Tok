<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class KodeGenerator
{
    /**
     * Hasilkan kode berurutan berdasarkan prefix (mis. MT-004, PRY-003, GD-002, SUP-004).
     */
    public static function next(string $table, string $column, string $prefix, int $padLength = 3): string
    {
        $codes = DB::table($table)
            ->where($column, 'like', $prefix . '-%')
            ->pluck($column);

        $maxNumber = 0;
        $pattern = '/^' . preg_quote($prefix, '/') . '-(\d+)$/';

        foreach ($codes as $code) {
            if (preg_match($pattern, (string) $code, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNumber) {
                    $maxNumber = $num;
                }
            }
        }

        return $prefix . '-' . str_pad((string) ($maxNumber + 1), $padLength, '0', STR_PAD_LEFT);
    }
}
