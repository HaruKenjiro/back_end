<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Hash password lama yang masih tersimpan plaintext.
     * Hash bcrypt selalu diawali $2y$ (atau $2a$/$2b$) dengan panjang 60 karakter.
     */
    public function up(): void
    {
        DB::table('users')->get(['id_user', 'password'])->each(function ($user) {
            if (preg_match('/^\$2[aby]\$\d{2}\$.{53}$/', (string) $user->password)) {
                return;
            }

            DB::table('users')
                ->where('id_user', $user->id_user)
                ->update(['password' => Hash::make((string) $user->password)]);
        });
    }

    public function down(): void
    {
        // Hash tidak dapat dikembalikan ke plaintext.
    }
};
