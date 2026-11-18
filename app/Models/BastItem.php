<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BastItem extends Model
{
    use HasFactory;

    protected $table = 'bast_items';

    protected $fillable = [
        'id_bast',
        'jenis_aset',
        'kode_aset',
        'nama_aset',
        'nomor_register',
        'merk_type',
        'tahun',
        'kondisi_saat_serah',
        'kelengkapan',
        'catatan',
        'nibar',
        'lokasi_alamat',
        'no_polisi',
        'no_mesin',
        'no_rangka',
        'no_bpkb',
        'pabrik',
    ];

    public function bast()
    {
        return $this->belongsTo(Bast::class, 'id_bast', 'id_bast');
    }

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
