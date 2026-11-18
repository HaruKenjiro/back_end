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
        Schema::table('aset_barang', function (Blueprint $table) {
            if (! Schema::hasColumn('aset_barang', 'pemegang')) {
                $table->string('pemegang', 100)->nullable()->after('ruangan');
            }
        });

        Schema::table('aset_kendaraan', function (Blueprint $table) {
            if (! Schema::hasColumn('aset_kendaraan', 'pemegang')) {
                $table->string('pemegang', 100)->nullable()->after('no_polisi');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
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
};
