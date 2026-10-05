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
    public $timestamps = false;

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
    ];
}
