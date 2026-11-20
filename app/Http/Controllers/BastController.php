<?php

namespace App\Http\Controllers;

use App\Models\Bast;
use App\Models\BastItem;
use App\Support\KodeGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BastController extends Controller
{
    /**
     * Tampilkan daftar dokumen BAST
     */
    public function index(Request $request)
    {
        $query = Bast::with('items');

        // Filter search
        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                    ->orWhere('pihak1_nama', 'like', "%{$search}%")
                    ->orWhere('pihak2_nama', 'like', "%{$search}%")
                    ->orWhere('pihak2_nip', 'like', "%{$search}%")
                    ->orWhere('pihak2_ruangan', 'like', "%{$search}%")
                    ->orWhereHas('items', function ($sub) use ($search) {
                        $sub->where('nama_aset', 'like', "%{$search}%")
                            ->orWhere('kode_aset', 'like', "%{$search}%")
                            ->orWhere('merk_type', 'like', "%{$search}%")
                            ->orWhere('no_polisi', 'like', "%{$search}%");
                    });
            });
        }

        // Filter status
        if ($request->filled('status') && $request->query('status') !== 'semua') {
            $query->where('status', $request->query('status'));
        }

        $items = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $items,
            'total' => $items->count(),
        ]);
    }

    /**
     * Simpan dokumen BAST baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nomor_surat' => 'required|string|max:100|unique:bast,nomor_surat',
            'tanggal_bast' => 'required|string',
            'jenis_penggunaan' => 'nullable|string|max:50',
            'pihak1_nama' => 'required|string|max:150',
            'pihak2_nama' => 'required|string|max:150',
            'items' => 'nullable|array',
        ]);

        return DB::transaction(function () use ($request) {
            // ID selalu dibuat server (ULID) agar tidak bentrok
            $idBast = KodeGenerator::unique('BAST-');

            $bast = Bast::create([
                'id_bast' => $idBast,
                'nomor_surat' => $request->nomor_surat,
                'tanggal_bast' => $request->tanggal_bast,
                'jenis_penggunaan' => $request->input('jenis_penggunaan', 'Penggunaan Tetap'),
                'tempat_serah_terima' => $request->input('tempat_serah_terima', 'Banjarmasin'),
                'pihak1_nama' => $request->pihak1_nama,
                'pihak1_nip' => $request->pihak1_nip,
                'pihak1_jabatan' => $request->pihak1_jabatan,
                'pihak1_unit' => $request->pihak1_unit,
                'pihak1_pangkat' => $request->pihak1_pangkat,
                'pihak1_alamat' => $request->pihak1_alamat,
                'pihak2_nama' => $request->pihak2_nama,
                'pihak2_nip' => $request->pihak2_nip,
                'pihak2_jabatan' => $request->pihak2_jabatan,
                'pihak2_ruangan' => $request->pihak2_ruangan,
                'pihak2_pangkat' => $request->pihak2_pangkat,
                'pihak2_alamat' => $request->pihak2_alamat,
                'pihak2_kode_pegawai' => $request->pihak2_kode_pegawai,
                'pakai_mengetahui' => (bool) $request->input('pakai_mengetahui', false),
                'mengetahui_nama' => $request->mengetahui_nama,
                'mengetahui_nip' => $request->mengetahui_nip,
                'mengetahui_jabatan' => $request->mengetahui_jabatan,
                'catatan_klausul' => $request->catatan_klausul,
                'tanggal_kembali_rencana' => $request->tanggal_kembali_rencana,
                'status' => $request->input('status', 'Draft'),
                'created_by' => $request->created_by,
            ]);

            // Simpan rincian items jika ada
            if ($request->has('items') && is_array($request->items)) {
                foreach ($request->items as $item) {
                    BastItem::create([
                        'id_bast' => $bast->id_bast,
                        'jenis_aset' => $item['jenis_aset'] ?? 'Barang',
                        'kode_aset' => $item['kode_aset'] ?? '-',
                        'nama_aset' => $item['nama_aset'] ?? '-',
                        'nomor_register' => $item['nomor_register'] ?? null,
                        'merk_type' => $item['merk_type'] ?? null,
                        'tahun' => isset($item['tahun']) ? (string) $item['tahun'] : null,
                        'kondisi_saat_serah' => $item['kondisi_saat_serah'] ?? 'Baik',
                        'kelengkapan' => $item['kelengkapan'] ?? null,
                        'catatan' => $item['catatan'] ?? null,
                        'nibar' => $item['nibar'] ?? null,
                        'lokasi_alamat' => $item['lokasi_alamat'] ?? null,
                        'no_polisi' => $item['no_polisi'] ?? null,
                        'no_mesin' => $item['no_mesin'] ?? null,
                        'no_rangka' => $item['no_rangka'] ?? null,
                        'no_bpkb' => $item['no_bpkb'] ?? null,
                        'pabrik' => $item['pabrik'] ?? null,
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Dokumen BAST berhasil disimpan ke database',
                'data' => $bast->load('items'),
            ], 201);
        });
    }

    /**
     * Tampilkan detail dokumen BAST
     */
    public function show($id)
    {
        $bast = Bast::with('items')->where('id_bast', $id)->first();

        if (! $bast) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen BAST tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $bast,
        ]);
    }

    /**
     * Perbarui dokumen BAST
     */
    public function update(Request $request, $id)
    {
        $bast = Bast::where('id_bast', $id)->first();

        if (! $bast) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen BAST tidak ditemukan',
            ], 404);
        }

        $request->validate([
            'nomor_surat' => [
                'sometimes', 'required', 'string', 'max:100',
                Rule::unique('bast', 'nomor_surat')->ignore($bast->id_bast, 'id_bast'),
            ],
        ]);

        return DB::transaction(function () use ($request, $bast) {
            $bast->update($request->only([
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
            ]));

            // Sinkronisasi items jika dikirimkan
            if ($request->has('items') && is_array($request->items)) {
                // Hapus items lama
                BastItem::where('id_bast', $bast->id_bast)->delete();

                // Masukkan items baru
                foreach ($request->items as $item) {
                    BastItem::create([
                        'id_bast' => $bast->id_bast,
                        'jenis_aset' => $item['jenis_aset'] ?? 'Barang',
                        'kode_aset' => $item['kode_aset'] ?? '-',
                        'nama_aset' => $item['nama_aset'] ?? '-',
                        'nomor_register' => $item['nomor_register'] ?? null,
                        'merk_type' => $item['merk_type'] ?? null,
                        'tahun' => isset($item['tahun']) ? (string) $item['tahun'] : null,
                        'kondisi_saat_serah' => $item['kondisi_saat_serah'] ?? 'Baik',
                        'kelengkapan' => $item['kelengkapan'] ?? null,
                        'catatan' => $item['catatan'] ?? null,
                        'nibar' => $item['nibar'] ?? null,
                        'lokasi_alamat' => $item['lokasi_alamat'] ?? null,
                        'no_polisi' => $item['no_polisi'] ?? null,
                        'no_mesin' => $item['no_mesin'] ?? null,
                        'no_rangka' => $item['no_rangka'] ?? null,
                        'no_bpkb' => $item['no_bpkb'] ?? null,
                        'pabrik' => $item['pabrik'] ?? null,
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Dokumen BAST berhasil diperbarui',
                'data' => $bast->load('items'),
            ]);
        });
    }

    /**
     * Hapus dokumen BAST
     */
    public function destroy($id)
    {
        $bast = Bast::where('id_bast', $id)->first();

        if (! $bast) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen BAST tidak ditemukan',
            ], 404);
        }

        // Karena foreign key cascadeOnDelete, bast_items otomatis terhapus
        $bast->delete();

        return response()->json([
            'success' => true,
            'message' => 'Dokumen BAST berhasil dihapus dari database',
        ]);
    }

    /**
     * Generate nomor surat BAST resmi
     */
    public function generateNomor(Request $request)
    {
        $tahun = (int) date('Y');
        $existingBasts = Bast::where('nomor_surat', 'like', "%/{$tahun}")->get();

        $maxNum = 0;
        foreach ($existingBasts as $b) {
            if (preg_match('/000\.2\.3\.2\/(\d+)\/Disnakertrans/', $b->nomor_surat, $m)) {
                $num = (int) $m[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }
        $nextNum = $maxNum + 1;

        do {
            $urutan = str_pad($nextNum, 3, '0', STR_PAD_LEFT);
            $nomor = "000.2.3.2/{$urutan}/Disnakertrans/{$tahun}";
            $nextNum++;
        } while (Bast::where('nomor_surat', $nomor)->exists());

        return response()->json([
            'success' => true,
            'nomor_surat' => $nomor,
        ]);
    }
}
