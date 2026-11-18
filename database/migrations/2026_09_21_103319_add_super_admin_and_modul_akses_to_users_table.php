<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(50) NOT NULL DEFAULT 'Petugas'");

        if (! Schema::hasColumn('users', 'modul_akses')) {
            Schema::table('users', function (Blueprint $table) {
                $table->text('modul_akses')->nullable()->after('role');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'modul_akses')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('modul_akses');
            });
        }
    }
};
