<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    use HasFactory;

    protected $table = 'ruangan';

    protected $primaryKey = 'id_ruangan';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_ruangan',
        'nama_ruangan',
        'gedung',
        'lantai',
        'penanggung_jawab',
        'kode_pegawai_pj',
        'ket',
    ];

    /**
     * Relasi ke Pegawai yang bertanggung jawab atas ruangan ini
     */
    public function penanggungJawab()
    {
        return $this->belongsTo(Pegawai::class, 'kode_pegawai_pj', 'kode_pegawai');
    }

    /**
     * Relasi ke AsetBarang yang berada di ruangan ini (via kolom ruangan string)
     * Catatan: ini query by nama ruangan, bukan FK, karena kolom ruangan di aset_barang adalah varchar
     */
    public function asetBarang()
    {
        return $this->hasMany(AsetBarang::class, 'ruangan', 'nama_ruangan');
    }
}
