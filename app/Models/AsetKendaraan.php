<?php

namespace App\Models;

use App\Rules\UniqueIfFilled;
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

    /** Kolom identitas yang tidak boleh sama antar kendaraan. */
    public const IDENTITY_COLUMNS = ['no_polisi', 'no_rangka', 'no_mesin', 'no_bpkb'];

    /**
     * Aturan validasi agar No. Polisi / Rangka / Mesin / BPKB tidak dobel.
     *
     * @return array<string, array<int, UniqueIfFilled>>
     */
    public static function identityRules(?string $ignoreKode = null): array
    {
        $rules = [];
        foreach (self::IDENTITY_COLUMNS as $column) {
            $rules[$column] = [new UniqueIfFilled('aset_kendaraan', $column, $ignoreKode, 'kode_aset_kendaraan')];
        }

        return $rules;
    }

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
