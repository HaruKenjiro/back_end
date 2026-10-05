<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Update aset_barang: Add foreign key kode_pegawai to pegawai table
        Schema::table('aset_barang', function (Blueprint $table) {
            if (!Schema::hasColumn('aset_barang', 'kode_pegawai')) {
                $table->string('kode_pegawai', 50)->nullable()->after('ruangan');
                $table->foreign('kode_pegawai')
                      ->references('kode_pegawai')
                      ->on('pegawai')
                      ->nullOnDelete()
                      ->cascadeOnUpdate();
            }
        });

        // 2. Update aset_kendaraan: Add foreign key kode_pegawai to pegawai table
        Schema::table('aset_kendaraan', function (Blueprint $table) {
            if (!Schema::hasColumn('aset_kendaraan', 'kode_pegawai')) {
                $table->string('kode_pegawai', 50)->nullable()->after('no_polisi');
                $table->foreign('kode_pegawai')
                      ->references('kode_pegawai')
                      ->on('pegawai')
                      ->nullOnDelete()
                      ->cascadeOnUpdate();
            }
        });

        // 3. Drop legacy plain text 'pemegang' columns
        Schema::table('aset_barang', function (Blueprint $table) {
            if (Schema::hasColumn('aset_barang', 'pemegang')) {
                $table->dropColumn('pemegang');
            }
        });

        Schema::table('aset_kendaraan', function (Blueprint $table) {
            if (Schema::hasColumn('aset_kendaraan', 'pemegang')) {
                $table->dropColumn('pemegang');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aset_barang', function (Blueprint $table) {
            if (Schema::hasColumn('aset_barang', 'kode_pegawai')) {
                $table->dropForeign(['kode_pegawai']);
                $table->dropColumn('kode_pegawai');
            }
            if (!Schema::hasColumn('aset_barang', 'pemegang')) {
                $table->string('pemegang', 100)->nullable()->after('ruangan');
            }
        });

        Schema::table('aset_kendaraan', function (Blueprint $table) {
            if (Schema::hasColumn('aset_kendaraan', 'kode_pegawai')) {
                $table->dropForeign(['kode_pegawai']);
                $table->dropColumn('kode_pegawai');
            }
            if (!Schema::hasColumn('aset_kendaraan', 'pemegang')) {
                $table->string('pemegang', 100)->nullable()->after('no_polisi');
            }
        });
    }
};
