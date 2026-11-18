<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan semua foreign key yang hilang supaya tidak ada data orphan
     * dan tidak terjadi kehilangan data / duplikasi.
     */
    public function up(): void
    {
        // ---------------------------------------------------------------
        // 1. persediaan → aset_barang (kode_barang)
        //    Tabel ini menyimpan kode_barang sebagai string biasa tanpa FK.
        //    Jika aset_barang dihapus, datanya jadi orphan.
        // ---------------------------------------------------------------
        Schema::table('persediaan', function (Blueprint $table) {
            $existing = collect(DB::select("
                SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = 'persediaan'
                AND COLUMN_NAME = 'kode_barang'
                AND REFERENCED_TABLE_NAME = 'aset_barang'
            "));
            if ($existing->isEmpty()) {
                $table->foreign('kode_barang')
                    ->references('kode_barang')
                    ->on('aset_barang')
                    ->restrictOnDelete()   // aset tidak bisa dihapus jika masih ada di persediaan
                    ->cascadeOnUpdate();
            }
        });

        // ---------------------------------------------------------------
        // 2. aset_tidak_terpakai → aset_barang / aset_kendaraan
        //    kode_aset mengacu ke salah satu tabel tergantung jenis_aset.
        //    Karena polymorphic, kita tambah kolom created_by saja (ke users)
        //    dan pastikan ada index agar query cepat.
        // ---------------------------------------------------------------
        Schema::table('aset_tidak_terpakai', function (Blueprint $table) {
            // Tambah kolom created_by untuk audit trail siapa yang input
            if (! Schema::hasColumn('aset_tidak_terpakai', 'created_by')) {
                $table->string('created_by', 50)->nullable()->after('ket');
                $table->foreign('created_by')
                    ->references('id_user')
                    ->on('users')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();
            }

            // Tambah timestamps jika belum ada (untuk audit trail)
            if (! Schema::hasColumn('aset_tidak_terpakai', 'created_at')) {
                $table->timestamp('created_at')->nullable()->useCurrent();
            }
            if (! Schema::hasColumn('aset_tidak_terpakai', 'updated_at')) {
                $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
            }

            // Index agar query berdasarkan kode_aset & jenis_aset cepat
            $table->index(['jenis_aset', 'kode_aset'], 'idx_aset_tidak_terpakai_kode');
        });

        // ---------------------------------------------------------------
        // 3. bast.created_by → users (id_user)
        //    Kolom created_by sudah ada tapi belum FK ke users.
        // ---------------------------------------------------------------
        Schema::table('bast', function (Blueprint $table) {
            // Cek apakah FK sudah ada
            $existing = collect(DB::select("
                SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = 'bast'
                AND COLUMN_NAME = 'created_by'
                AND REFERENCED_TABLE_NAME = 'users'
            "));
            if ($existing->isEmpty()) {
                // Ubah panjang kolom created_by agar cocok dengan id_user (50)
                $table->string('created_by', 50)->nullable()->change();
                $table->foreign('created_by')
                    ->references('id_user')
                    ->on('users')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();
            }
        });

        // ---------------------------------------------------------------
        // 4. perencanaan_pembelian → users (dibuat_oleh)
        //    Tidak ada kolom audit siapa yang buat rencana pembelian.
        // ---------------------------------------------------------------
        Schema::table('perencanaan_pembelian', function (Blueprint $table) {
            if (! Schema::hasColumn('perencanaan_pembelian', 'dibuat_oleh')) {
                $table->string('dibuat_oleh', 50)->nullable()->after('dibuat_pada');
                $table->foreign('dibuat_oleh')
                    ->references('id_user')
                    ->on('users')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();
            }

            // Tambah updated_at untuk tracking perubahan status
            if (! Schema::hasColumn('perencanaan_pembelian', 'updated_at')) {
                $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
            }
        });

        // ---------------------------------------------------------------
        // 5. bast_items → aset_barang dan aset_kendaraan
        //    kode_aset ada di bast_items tapi tidak ada FK.
        //    Karena polymorphic (Barang|Kendaraan), tidak bisa FK langsung.
        //    Tambah index agar lookup cepat dan tidak query lambat.
        // ---------------------------------------------------------------
        Schema::table('bast_items', function (Blueprint $table) {
            // Index untuk pencarian cepat
            $indexes = collect(DB::select('SHOW INDEX FROM bast_items'))->pluck('Key_name')->toArray();
            if (! in_array('idx_bast_items_kode_aset', $indexes)) {
                $table->index(['jenis_aset', 'kode_aset'], 'idx_bast_items_kode_aset');
            }
        });

        // ---------------------------------------------------------------
        // 6. persediaan — tambahkan UNIQUE constraint
        //    untuk mencegah duplikasi data (tahun+periode+kode_barang harus unik)
        // ---------------------------------------------------------------
        Schema::table('persediaan', function (Blueprint $table) {
            $indexes = collect(DB::select('SHOW INDEX FROM persediaan'))->pluck('Key_name')->toArray();
            if (! in_array('unique_persediaan_tahun_periode_barang', $indexes)) {
                $table->unique(['tahun', 'periode', 'kode_barang'], 'unique_persediaan_tahun_periode_barang');
            }
        });

        // ---------------------------------------------------------------
        // 7. Ruangan — tambah relasi ke pegawai sebagai penanggung_jawab FK
        //    Kolom penanggung_jawab saat ini adalah varchar, bukan FK ke pegawai.
        //    Tambah kolom kode_pegawai_pj sebagai FK yang proper.
        // ---------------------------------------------------------------
        Schema::table('ruangan', function (Blueprint $table) {
            if (! Schema::hasColumn('ruangan', 'kode_pegawai_pj')) {
                $table->string('kode_pegawai_pj', 50)->nullable()->after('penanggung_jawab');
                $table->foreign('kode_pegawai_pj')
                    ->references('kode_pegawai')
                    ->on('pegawai')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();
            }

            // Tambah timestamps jika belum ada
            if (! Schema::hasColumn('ruangan', 'updated_at')) {
                $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
            }
        });
    }

    /**
     * Rollback semua perubahan.
     */
    public function down(): void
    {
        Schema::table('persediaan', function (Blueprint $table) {
            try {
                $table->dropUnique('unique_persediaan_tahun_periode_barang');
            } catch (Exception $e) {
            }
            try {
                $table->dropForeign(['kode_barang']);
            } catch (Exception $e) {
            }
        });

        Schema::table('aset_tidak_terpakai', function (Blueprint $table) {
            try {
                $table->dropIndex('idx_aset_tidak_terpakai_kode');
            } catch (Exception $e) {
            }
            if (Schema::hasColumn('aset_tidak_terpakai', 'created_by')) {
                try {
                    $table->dropForeign(['created_by']);
                } catch (Exception $e) {
                }
                $table->dropColumn('created_by');
            }
            if (Schema::hasColumn('aset_tidak_terpakai', 'created_at')) {
                $table->dropColumn('created_at');
            }
            if (Schema::hasColumn('aset_tidak_terpakai', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
        });

        Schema::table('bast', function (Blueprint $table) {
            try {
                $table->dropForeign(['created_by']);
            } catch (Exception $e) {
            }
        });

        Schema::table('perencanaan_pembelian', function (Blueprint $table) {
            if (Schema::hasColumn('perencanaan_pembelian', 'dibuat_oleh')) {
                try {
                    $table->dropForeign(['dibuat_oleh']);
                } catch (Exception $e) {
                }
                $table->dropColumn('dibuat_oleh');
            }
            if (Schema::hasColumn('perencanaan_pembelian', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
        });

        Schema::table('bast_items', function (Blueprint $table) {
            try {
                $table->dropIndex('idx_bast_items_kode_aset');
            } catch (Exception $e) {
            }
        });

        Schema::table('ruangan', function (Blueprint $table) {
            if (Schema::hasColumn('ruangan', 'kode_pegawai_pj')) {
                try {
                    $table->dropForeign(['kode_pegawai_pj']);
                } catch (Exception $e) {
                }
                $table->dropColumn('kode_pegawai_pj');
            }
            if (Schema::hasColumn('ruangan', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
        });
    }
};
