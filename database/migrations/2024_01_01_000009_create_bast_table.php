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
        Schema::create('bast', function (Blueprint $table) {
            $table->string('id_bast', 50)->primary();
            $table->string('nomor_surat', 100)->unique();
            $table->date('tanggal_bast');
            $table->string('jenis_penggunaan', 50)->default('Penggunaan Tetap');
            $table->string('tempat_serah_terima', 255)->nullable();

            // Pihak I (Penyerah)
            $table->string('pihak1_nama', 150);
            $table->string('pihak1_nip', 50)->nullable();
            $table->string('pihak1_jabatan', 150)->nullable();
            $table->string('pihak1_unit', 150)->nullable();
            $table->string('pihak1_pangkat', 100)->nullable();
            $table->text('pihak1_alamat')->nullable();

            // Pihak II (Penerima)
            $table->string('pihak2_nama', 150);
            $table->string('pihak2_nip', 50)->nullable();
            $table->string('pihak2_jabatan', 150)->nullable();
            $table->string('pihak2_ruangan', 100)->nullable();
            $table->string('pihak2_pangkat', 100)->nullable();
            $table->text('pihak2_alamat')->nullable();
            $table->string('pihak2_kode_pegawai', 50)->nullable();

            // Mengetahui
            $table->boolean('pakai_mengetahui')->default(false);
            $table->string('mengetahui_nama', 150)->nullable();
            $table->string('mengetahui_nip', 50)->nullable();
            $table->string('mengetahui_jabatan', 150)->nullable();

            // Konten & Klausul
            $table->text('catatan_klausul')->nullable();
            $table->date('tanggal_kembali_rencana')->nullable();

            // Status & Meta
            $table->string('status', 30)->default('Draft'); // Draft, Diserahkan, Dikembalikan, Dibatalkan
            $table->string('created_by', 100)->nullable();
            $table->timestamps();

            // Foreign key to pegawai table
            $table->foreign('pihak2_kode_pegawai')
                  ->references('kode_pegawai')
                  ->on('pegawai')
                  ->nullOnDelete()
                  ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bast');
    }
};
