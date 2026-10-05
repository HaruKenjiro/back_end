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
        Schema::create('perencanaan_pembelian', function (Blueprint $table) {
            $table->string('id_rencana', 50)->primary();
            $table->enum('jenis', ['Barang', 'Kendaraan'])->default('Barang');
            $table->string('nama_barang', 100);
            $table->decimal('estimasi_harga', 15, 2)->default(0.00);
            $table->integer('jumlah')->default(1);
            $table->string('prioritas', 20)->default('Medium');
            $table->string('status', 30)->default('Menunggu Persetujuan');
            $table->string('kategori', 50)->nullable();
            $table->string('ruangan_alokasi', 100)->nullable();
            $table->string('pabrik', 100)->nullable();
            $table->string('kegunaan_dinas', 255)->nullable();
            $table->timestamp('dibuat_pada')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perencanaan_pembelian');
    }
};
