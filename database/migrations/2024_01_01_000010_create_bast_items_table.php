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
        Schema::create('bast_items', function (Blueprint $table) {
            $table->id();
            $table->string('id_bast', 50);
            $table->string('jenis_aset', 20)->default('Barang'); // Barang | Kendaraan
            $table->string('kode_aset', 50);
            $table->string('nama_aset', 255);
            $table->string('nomor_register', 100)->nullable();
            $table->string('merk_type', 150)->nullable();
            $table->string('tahun', 20)->nullable();
            $table->string('kondisi_saat_serah', 100)->nullable();
            $table->text('kelengkapan')->nullable();
            $table->text('catatan')->nullable();
            $table->string('nibar', 100)->nullable();
            $table->text('lokasi_alamat')->nullable();

            // Kendaraan specifics
            $table->string('no_polisi', 50)->nullable();
            $table->string('no_mesin', 100)->nullable();
            $table->string('no_rangka', 100)->nullable();
            $table->string('no_bpkb', 100)->nullable();
            $table->string('pabrik', 100)->nullable();

            $table->timestamps();

            // Foreign key to bast table with cascade delete
            $table->foreign('id_bast')
                  ->references('id_bast')
                  ->on('bast')
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bast_items');
    }
};
