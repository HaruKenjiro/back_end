<?php

namespace App\Models;

use App\Support\KodeGenerator;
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
     * Daftarkan ruangan ke master Ruangan bila namanya belum ada, agar ruangan baru
     * yang diketik di form (rencana / aset) muncul di dropdown berikutnya.
     * Nilai kosong, "-", atau kode ruangan yang sudah ada (mis. RNG-001) diabaikan.
     */
    public static function daftarkanJikaBaru(?string $nama): ?self
    {
        $nama = trim((string) $nama);

        if ($nama === '' || $nama === '-') {
            return null;
        }

        $sudahAda = static::where('id_ruangan', $nama)
            ->orWhereRaw('LOWER(TRIM(nama_ruangan)) = ?', [mb_strtolower($nama)])
            ->exists();

        if ($sudahAda) {
            return null;
        }

        return static::create([
            'id_ruangan' => KodeGenerator::next('ruangan', 'id_ruangan', 'RNG'),
            'nama_ruangan' => $nama,
            'ket' => 'Ditambahkan otomatis dari isian form',
        ]);
    }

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
