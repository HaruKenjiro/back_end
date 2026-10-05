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
        Schema::create('pegawai', function (Blueprint $table) {
            $table->string('kode_pegawai', 50)->primary();
            $table->string('nama_pegawai', 100);
            $table->string('nip', 50)->nullable();
            $table->string('nik', 50)->nullable();
            $table->string('jabatan', 100)->nullable();
            $table->string('ruangan', 100)->nullable();
            $table->string('pangkat', 50)->nullable();
            $table->string('no_hp', 50)->nullable();
            $table->text('ket')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
