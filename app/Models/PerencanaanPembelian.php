<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerencanaanPembelian extends Model
{
    use HasFactory;

    protected $table = 'perencanaan_pembelian';

    protected $primaryKey = 'id_rencana';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id_rencana',
        'jenis',
        'nama_barang',
        'estimasi_harga',
        'jumlah',
        'prioritas',
        'status',
        'kategori',
        'ruangan_alokasi',
        'pabrik',
        'kegunaan_dinas',
        'dibuat_pada',
        'dibuat_oleh',
    ];

    protected $casts = [
        'dibuat_pada' => 'datetime',
        'estimasi_harga' => 'float',
    ];

    /**
     * Relasi ke User yang membuat perencanaan pembelian
     */
    public function dibuatOleh()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh', 'id_user');
    }
}
