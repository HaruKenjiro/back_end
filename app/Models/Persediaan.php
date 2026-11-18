<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Persediaan extends Model
{
    use HasFactory;

    protected $table = 'persediaan';

    protected $fillable = [
        'tahun',
        'tanggal',
        'periode',
        'kode_barang',
        'nama_barang',
        'satuan',
        'saldo_awal_qty',
        'saldo_awal_rp',
        'tambah_qty',
        'tambah_rp',
        'kurang_qty',
        'kurang_rp',
        'saldo_akhir_qty',
        'saldo_akhir_rp',
        'keterangan',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'tanggal' => 'date:Y-m-d',
        'saldo_awal_qty' => 'integer',
        'saldo_awal_rp' => 'float',
        'tambah_qty' => 'integer',
        'tambah_rp' => 'float',
        'kurang_qty' => 'integer',
        'kurang_rp' => 'float',
        'saldo_akhir_qty' => 'integer',
        'saldo_akhir_rp' => 'float',
    ];

    /**
     * Booted logic: Otomatis menghitung Saldo Akhir hanya jika tidak diisi manual
     */
    protected static function booted()
    {
        static::saving(function ($item) {
            // Jika tahun belum terisi tetapi tanggal ada, ambil tahun dari tanggal
            if (empty($item->tahun) && ! empty($item->tanggal)) {
                $item->tahun = (int) date('Y', strtotime($item->tanggal));
            } elseif (empty($item->tahun)) {
                $item->tahun = (int) date('Y');
            }

            // Jika saldo_akhir_qty tidak diisi (null), hitung dari saldo awal + tambah - kurang
            if (is_null($item->saldo_akhir_qty)) {
                $item->saldo_akhir_qty = (int) ($item->saldo_awal_qty ?? 0)
                                       + (int) ($item->tambah_qty ?? 0)
                                       - (int) ($item->kurang_qty ?? 0);
            }

            // Jika saldo_akhir_rp tidak diisi (null), hitung dari saldo awal + tambah - kurang
            if (is_null($item->saldo_akhir_rp)) {
                $item->saldo_akhir_rp = (float) ($item->saldo_awal_rp ?? 0)
                                      + (float) ($item->tambah_rp ?? 0)
                                      - (float) ($item->kurang_rp ?? 0);
            }
        });
    }

    /**
     * Relasi opsional ke Master Aset Barang
     */
    public function asetBarang()
    {
        return $this->belongsTo(AsetBarang::class, 'kode_barang', 'kode_barang');
    }
}
