<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    protected $table = 'pegawai';
    protected $primaryKey = 'kode_pegawai';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kode_pegawai',
        'nama_pegawai',
        'nip',
        'nik',
        'jabatan',
        'ruangan',
        'pangkat',
        'no_hp',
        'ket',
        'created_at',
    ];

    public function asetBarang()
    {
        return $this->hasMany(AsetBarang::class, 'kode_pegawai', 'kode_pegawai');
    }

    public function asetKendaraan()
    {
        return $this->hasMany(AsetKendaraan::class, 'kode_pegawai', 'kode_pegawai');
    }
}
