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

    /**
     * Relasi ke BAST dimana pegawai ini sebagai pihak penerima (Pihak II)
     */
    public function bastSebagaiPenerima()
    {
        return $this->hasMany(Bast::class, 'pihak2_kode_pegawai', 'kode_pegawai');
    }

    /**
     * Relasi ke ruangan yang dikelola pegawai ini sebagai PJ
     */
    public function ruanganDikelola()
    {
        return $this->hasMany(Ruangan::class, 'kode_pegawai_pj', 'kode_pegawai');
    }
}
