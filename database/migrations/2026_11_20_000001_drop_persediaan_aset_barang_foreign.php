<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Persediaan berisi barang habis pakai dengan kode kategori (ATK, KDC, KOM, ...),
 * bukan aset tetap di tabel aset_barang. Foreign key persediaan.kode_barang ->
 * aset_barang membuat setiap penambahan data persediaan gagal, jadi dilepas.
 * Index biasa pada kode_barang tetap ada untuk pencarian.
 */
return new class extends Migration
{
    private const FOREIGN = 'persediaan_kode_barang_foreign';

    public function up(): void
    {
        if ($this->foreignExists()) {
            Schema::table('persediaan', function (Blueprint $table) {
                $table->dropForeign(self::FOREIGN);
            });
        }
    }

    public function down(): void
    {
        if (! $this->foreignExists()) {
            Schema::table('persediaan', function (Blueprint $table) {
                $table->foreign('kode_barang', self::FOREIGN)
                    ->references('kode_barang')
                    ->on('aset_barang')
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();
            });
        }
    }

    private function foreignExists(): bool
    {
        return DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'persediaan')
            ->where('CONSTRAINT_NAME', self::FOREIGN)
            ->exists();
    }
};
