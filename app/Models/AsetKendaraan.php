<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsetKendaraan extends Model
{
    use HasFactory;

    protected $table = 'aset_kendaraan';

    protected $primaryKey = 'kode_aset_kendaraan';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'kode_aset_kendaraan',
        'nama_kendaraan',
        'tahun',
        'register',
        'merk_type',
        'no_polisi',
        'kode_pegawai',
        'no_mesin',
        'no_bpkb',
        'pabrik',
        'no_rangka',
        'bahan',
        'ukuran',
        'asal',
        'kondisi',
        'jumlah',
        'nilai',
        'ket',
        'created_at',
    ];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'kode_pegawai', 'kode_pegawai');
    }

    /**
     * Relasi ke data aset tidak terpakai
     */
    public function asetTidakTerpakai()
    {
        return $this->hasMany(AsetTidakTerpakai::class, 'kode_aset', 'kode_aset_kendaraan');
    }

    /**
     * Relasi ke item BAST yang menggunakan kendaraan ini
     */
    public function bastItems()
    {
        return $this->hasMany(BastItem::class, 'kode_aset', 'kode_aset_kendaraan');
    }
}
