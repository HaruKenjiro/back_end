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
        Schema::create('aset_tidak_terpakai', function (Blueprint $table) {
            $table->string('id_pengalihan', 50)->primary();
            $table->string('jenis_aset', 20);
            $table->string('kode_aset', 50);
            $table->string('nama_aset', 100)->nullable();
            $table->string('ruangan_or_no_polisi', 100)->nullable();
            $table->integer('jumlah')->default(1);
            $table->string('alasan_penarikan', 150);
            $table->date('tanggal_penarikan');
            $table->string('status', 30)->default('Dihapuskan');
            $table->decimal('nilai_aset', 15, 2)->default(0.00);
            $table->text('ket')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aset_tidak_terpakai');
    }
};
