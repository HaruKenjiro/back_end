<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel persediaan (sebelumnya bernama mutasi_persediaan, sudah diganti).
     * Migration ini dicek dulu — jika tabel persediaan sudah ada, skip.
     */
    public function up(): void
    {
        // Jika tabel persediaan belum ada, buat sekarang
        if (! Schema::hasTable('persediaan')) {
            Schema::create('persediaan', function (Blueprint $table) {
                $table->id();
                $table->year('tahun');
                $table->date('tanggal')->nullable();
                $table->string('periode', 50)->nullable(); // "Semester 1", "Januari", "Triwulan I", dll.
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

        // Jika tabel lama mutasi_persediaan masih ada, hapus (cleanup)
        Schema::dropIfExists('mutasi_persediaan');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('persediaan');
    }
};
