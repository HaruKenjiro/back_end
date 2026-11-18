<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsetTidakTerpakai extends Model
{
    use HasFactory;

    protected $table = 'aset_tidak_terpakai';

    protected $primaryKey = 'id_pengalihan';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = true;

    protected $fillable = [
        'id_pengalihan',
        'jenis_aset',
        'kode_aset',
        'nama_aset',
        'ruangan_or_no_polisi',
        'jumlah',
        'alasan_penarikan',
        'tanggal_penarikan',
        'status',
        'nilai_aset',
        'ket',
        'created_by',
    ];

    protected $casts = [
        'tanggal_penarikan' => 'date:Y-m-d',
    ];

    /**
     * Relasi ke AsetBarang (jika jenis_aset = 'Barang')
     */
    public function asetBarang()
    {
        return $this->belongsTo(AsetBarang::class, 'kode_aset', 'kode_barang');
    }

    /**
     * Relasi ke AsetKendaraan (jika jenis_aset = 'Kendaraan')
     */
    public function asetKendaraan()
    {
        return $this->belongsTo(AsetKendaraan::class, 'kode_aset', 'kode_aset_kendaraan');
    }

    /**
     * Relasi ke User yang menginput data pengalihan
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id_user');
    }

    /**
     * Helper: ambil relasi aset yang tepat berdasarkan jenis_aset
     */
    public function getAsetAttribute()
    {
        if ($this->jenis_aset === 'Kendaraan') {
            return $this->asetKendaraan;
        }

        return $this->asetBarang;
    }
}
