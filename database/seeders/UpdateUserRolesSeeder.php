<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateUserRolesSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Super Admin (Full Access + Kelola Akun)
        DB::table('users')->where('email', 'admin@inventaris.com')->update([
            'role' => 'Super Admin',
            'modul_akses' => null,
        ]);

        // 2. Admin Biasa (All operational menus, NO Kelola Akun)
        DB::table('users')->where('email', 'admin@inventaris.go.id')->update([
            'role' => 'Admin',
            'modul_akses' => json_encode(['perencanaan', 'data-inventaris', 'persediaan', 'aset-tidak-terpakai', 'surat-bast', 'pegawai']),
        ]);

        // 3. Petugas (Only Data Inventaris & Persediaan)
        DB::table('users')->where('email', 'petugas@inventaris.com')->update([
            'role' => 'Petugas',
            'modul_akses' => json_encode(['data-inventaris', 'persediaan']),
        ]);

        DB::table('users')->where('email', 'budi@inventaris.go.id')->update([
            'role' => 'Petugas',
            'modul_akses' => json_encode(['data-inventaris', 'persediaan']),
        ]);

        DB::table('users')->where('email', 'ter@jijnunuf.com')->update([
            'role' => 'Petugas',
            'modul_akses' => json_encode(['data-inventaris', 'persediaan']),
        ]);
    }
}
