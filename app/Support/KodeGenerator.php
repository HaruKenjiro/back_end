<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KodeGenerator
{
    /**
     * Kode berurutan berikutnya, mis. BRG-001, BRG-002, ...
     * Nomor diambil dari angka terbesar yang sudah ada (bukan jumlah baris),
     * jadi tetap aman walau ada data yang dihapus.
     */
    public static function next(string $table, string $column, string $prefix, int $pad = 3): string
    {
        $max = DB::table($table)
            ->where($column, 'like', $prefix.'-%')
            ->pluck($column)
            ->map(fn ($kode) => preg_match('/^'.preg_quote($prefix, '/').'-(\d+)$/', $kode, $m) ? (int) $m[1] : 0)
            ->max() ?? 0;

        do {
            $kode = $prefix.'-'.str_pad((string) ++$max, $pad, '0', STR_PAD_LEFT);
        } while (DB::table($table)->where($column, $kode)->exists());

        return $kode;
    }

    /**
     * ID unik acak berawalan, mis. "rb-01jd3k..." (ULID, tidak bisa bentrok
     * walau dua data disimpan di detik yang sama).
     */
    public static function unique(string $prefix): string
    {
        return $prefix.strtolower((string) Str::ulid());
    }
}
