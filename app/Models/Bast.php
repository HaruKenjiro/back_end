<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bast extends Model
{
    use HasFactory;

    protected $table = 'bast';

    protected $primaryKey = 'id_bast';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_bast',
        'nomor_surat',
        'tanggal_bast',
        'jenis_penggunaan',
        'tempat_serah_terima',
        'pihak1_nama',
        'pihak1_nip',
        'pihak1_jabatan',
        'pihak1_unit',
        'pihak1_pangkat',
        'pihak1_alamat',
        'pihak2_nama',
        'pihak2_nip',
        'pihak2_jabatan',
        'pihak2_ruangan',
        'pihak2_pangkat',
        'pihak2_alamat',
        'pihak2_kode_pegawai',
        'pakai_mengetahui',
        'mengetahui_nama',
        'mengetahui_nip',
        'mengetahui_jabatan',
        'catatan_klausul',
        'tanggal_kembali_rencana',
        'status',
        'created_by',
    ];

    protected $casts = [
        'pakai_mengetahui' => 'boolean',
        'tanggal_bast' => 'date:Y-m-d',
        'tanggal_kembali_rencana' => 'date:Y-m-d',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(BastItem::class, 'id_bast', 'id_bast');
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'pihak2_kode_pegawai', 'kode_pegawai');
    }

    /**
     * Relasi ke User yang membuat BAST
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id_user');
    }
}
