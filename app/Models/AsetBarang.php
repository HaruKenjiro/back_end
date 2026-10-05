<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsetBarang extends Model
{
    use HasFactory;

    protected $table = 'aset_barang';
    protected $primaryKey = 'kode_barang';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'nomor_register',
        'merk_type',
        'ruangan',
        'kode_pegawai',
        'tahun',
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
}
