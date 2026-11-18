<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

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

    public function getAuthPassword()
    {
        return $this->password;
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
