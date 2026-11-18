<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_SUPER_ADMIN = 'Super Admin';

    public const ROLE_ADMIN = 'Admin';

    public const ROLE_PETUGAS = 'Petugas';

    public const ROLES = [self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN, self::ROLE_PETUGAS];

    /** Modul (menu) yang bisa diberikan lewat kolom modul_akses. */
    public const MODULES = [
        'perencanaan',
        'data-inventaris',
        'persediaan',
        'aset-tidak-terpakai',
        'surat-bast',
        'pegawai',
    ];

    protected $table = 'users';

    protected $primaryKey = 'id_user';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'nama',
        'email',
        'password',
        'role',
        'modul_akses',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'modul_akses' => 'array',
    ];

    /**
     * Cocokkan password. Password disimpan terbaca (plaintext) di database,
     * tapi akun lama yang masih berupa hash bcrypt tetap didukung.
     */
    public function passwordMatches(string $plain): bool
    {
        $stored = (string) $this->password;

        if (preg_match('/^\$2[aby]\$/', $stored)) {
            try {
                return Hash::check($plain, $stored);
            } catch (\RuntimeException) {
                return false;
            }
        }

        return hash_equals($stored, $plain);
    }

    /**
     * Relasi ke BAST yang dibuat oleh user ini
     */
    public function bast()
    {
        return $this->hasMany(Bast::class, 'created_by', 'id_user');
    }

    /**
     * Relasi ke PerencanaanPembelian yang dibuat oleh user ini
     */
    public function perencanaanPembelian()
    {
        return $this->hasMany(PerencanaanPembelian::class, 'dibuat_oleh', 'id_user');
    }

    /**
     * Relasi ke AsetTidakTerpakai yang diinput oleh user ini
     */
    public function asetTidakTerpakai()
    {
        return $this->hasMany(AsetTidakTerpakai::class, 'created_by', 'id_user');
    }
}
