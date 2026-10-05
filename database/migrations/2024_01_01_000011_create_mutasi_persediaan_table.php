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
        Schema::create('mutasi_persediaan', function (Blueprint $table) {
            $table->id();
            $table->year('tahun');
            $table->string('periode', 50); // Contoh: "Semester 1", "Januari", "Triwulan I", dll.
            $table->string('kode_barang', 50);
            $table->string('nama_barang', 150);
            $table->string('satuan', 30)->default('Unit');

            // Saldo Awal
            $table->integer('saldo_awal_qty')->default(0);
            $table->decimal('saldo_awal_rp', 15, 2)->default(0.00);

            // Penambahan
            $table->integer('tambah_qty')->default(0);
            $table->decimal('tambah_rp', 15, 2)->default(0.00);

            // Pengurangan
            $table->integer('kurang_qty')->default(0);
            $table->decimal('kurang_rp', 15, 2)->default(0.00);

            // Saldo Akhir
            $table->integer('saldo_akhir_qty')->default(0);
            $table->decimal('saldo_akhir_rp', 15, 2)->default(0.00);

            $table->text('keterangan')->nullable();
            $table->timestamps();

            // Index pencarian
            $table->index(['tahun', 'periode']);
            $table->index('kode_barang');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutasi_persediaan');
    }
};
