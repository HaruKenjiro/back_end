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
        Schema::create('aset_kendaraan', function (Blueprint $table) {
            $table->string('kode_aset_kendaraan', 50)->primary();
            $table->string('nama_kendaraan', 100);
            $table->integer('tahun')->nullable();
            $table->string('register', 50)->nullable();
            $table->string('merk_type', 50)->nullable();
            $table->string('no_polisi', 50);
            $table->string('no_mesin', 50)->nullable();
            $table->string('no_bpkb', 50)->nullable();
            $table->string('pabrik', 50)->nullable();
            $table->string('no_rangka', 50)->nullable();
            $table->string('bahan', 100)->nullable();
            $table->string('ukuran', 50)->nullable();
            $table->string('asal', 50)->nullable();
            $table->string('kondisi', 20)->default('Baik');
            $table->integer('jumlah')->default(1);
            $table->decimal('nilai', 15, 2)->default(0.00);
            $table->text('ket')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aset_kendaraan');
    }
};
