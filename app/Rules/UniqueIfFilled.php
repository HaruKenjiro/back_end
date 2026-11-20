<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

/**
 * Pastikan nilai belum dipakai baris lain (tanpa membedakan huruf besar/kecil
 * dan spasi di awal/akhir). Nilai kosong atau "-" dilewati, karena banyak
 * kolom memakai "-" sebagai tanda "tidak ada" (mis. No. Polisi, NIP).
 */
class UniqueIfFilled implements ValidationRule
{
    public function __construct(
        private string $table,
        private string $column,
        private ?string $ignoreId = null,
        private ?string $idColumn = null,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $normalized = mb_strtolower(trim((string) $value));

        if ($normalized === '' || $normalized === '-') {
            return;
        }

        $query = DB::table($this->table)
            ->whereRaw("LOWER(TRIM(`{$this->column}`)) = ?", [$normalized]);

        if ($this->ignoreId !== null && $this->idColumn !== null) {
            $query->where($this->idColumn, '!=', $this->ignoreId);
        }

        if ($query->exists()) {
            $fail(':attribute "'.trim((string) $value).'" sudah terdaftar.');
        }
    }
}
