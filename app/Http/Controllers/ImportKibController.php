<?php

namespace App\Http\Controllers;

use App\Models\AsetBarang;
use App\Models\AsetKendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ImportKibController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'barang' => 'nullable|array',
            'kendaraan' => 'nullable|array',
        ]);

        $barangItems = $request->input('barang', []);
        $kendaraanItems = $request->input('kendaraan', []);

        $savedBarangCount = 0;
        $savedKendaraanCount = 0;

        DB::beginTransaction();

        try {
            // Process Barang Items
            foreach ($barangItems as $index => $item) {
                $rawKode = trim($item['kode_barang'] ?? $item['kode_aset'] ?? '');
                if (empty($rawKode)) {
                    $rawKode = 'BRG-IMP-' . time() . '-' . ($index + 1);
                }

                // Ensure unique kode_barang
                $finalKode = $rawKode;
                $counter = 1;
                while (AsetBarang::where('kode_barang', $finalKode)->exists()) {
                    $finalKode = $rawKode . '-' . $counter;
                    $counter++;
                }

                $namaBarang = trim($item['nama_barang'] ?? $item['nama_aset'] ?? 'Barang Tanpa Nama');
                $nomorRegister = trim($item['nomor_register'] ?? $item['register'] ?? '');
                $merkType = trim($item['merk_type'] ?? '');
                $pemegang = trim($item['pemegang'] ?? $item['pemakai'] ?? $item['penanggung_jawab'] ?? '');
                $tahun = (int) ($item['tahun'] ?? date('Y'));
                $bahan = trim($item['bahan'] ?? '');
                $ukuran = trim($item['ukuran'] ?? '');
                $asal = trim($item['asal'] ?? $item['asal_usul'] ?? 'Pengadaan APBD');
                
                $rawKondisi = trim($item['kondisi'] ?? 'Baik');
                $kondisi = (str_contains(strtolower($rawKondisi), 'rusak') || str_contains(strtolower($rawKondisi), 'perlu')) 
                    ? 'Perlu Perbaikan' 
                    : 'Baik';

                $jumlah = (int) ($item['jumlah'] ?? 1);
                if ($jumlah <= 0) $jumlah = 1;

                $nilai = (float) ($item['nilai'] ?? $item['harga'] ?? 0);
                $ket = trim($item['ket'] ?? $item['keterangan'] ?? '');

                AsetBarang::create([
                    'kode_barang' => $finalKode,
                    'nama_barang' => $namaBarang,
                    'nomor_register' => $nomorRegister,
                    'merk_type' => $merkType,
                    'ruangan' => $item['ruangan'] ?? $item['id_ruangan'] ?? null,
                    'pemegang' => !empty($pemegang) ? $pemegang : null,
                    'tahun' => $tahun,
                    'bahan' => $bahan,
                    'ukuran' => $ukuran,
                    'asal' => $asal,
                    'kondisi' => $kondisi,
                    'jumlah' => $jumlah,
                    'nilai' => $nilai,
                    'ket' => $ket,
                    'created_at' => now(),
                ]);

                $savedBarangCount++;
            }

            // Process Kendaraan Items
            foreach ($kendaraanItems as $index => $item) {
                $rawKode = trim($item['kode_aset_kendaraan'] ?? $item['kode_aset'] ?? $item['kode_barang'] ?? '');
                if (empty($rawKode)) {
                    $rawKode = 'KND-IMP-' . time() . '-' . ($index + 1);
                }

                // Ensure unique kode_aset_kendaraan
                $finalKode = $rawKode;
                $counter = 1;
                while (AsetKendaraan::where('kode_aset_kendaraan', $finalKode)->exists()) {
                    $finalKode = $rawKode . '-' . $counter;
                    $counter++;
                }

                $namaKendaraan = trim($item['nama_kendaraan'] ?? $item['nama_aset'] ?? 'Kendaraan Tanpa Nama');
                $tahun = (int) ($item['tahun'] ?? date('Y'));
                $register = trim($item['register'] ?? $item['nomor_register'] ?? '');
                $merkType = trim($item['merk_type'] ?? '');
                $noPolisi = trim($item['no_polisi'] ?? '-');
                $pemegang = trim($item['pemegang'] ?? $item['pemakai'] ?? $item['penanggung_jawab'] ?? '');
                $noMesin = trim($item['no_mesin'] ?? '');
                $noBpkb = trim($item['no_bpkb'] ?? '');
                $pabrik = trim($item['pabrik'] ?? '');
                $noRangka = trim($item['no_rangka'] ?? '');
                $bahan = trim($item['bahan'] ?? '');
                $ukuran = trim($item['ukuran'] ?? '');
                $asal = trim($item['asal'] ?? $item['asal_usul'] ?? 'Pengadaan APBD');

                $rawKondisi = trim($item['kondisi'] ?? 'Baik');
                $kondisi = (str_contains(strtolower($rawKondisi), 'rusak') || str_contains(strtolower($rawKondisi), 'perlu')) 
                    ? 'Perlu Perbaikan' 
                    : 'Baik';

                $jumlah = (int) ($item['jumlah'] ?? 1);
                if ($jumlah <= 0) $jumlah = 1;

                $nilai = (float) ($item['nilai'] ?? $item['harga'] ?? 0);
                $ket = trim($item['ket'] ?? $item['keterangan'] ?? '');

                AsetKendaraan::create([
                    'kode_aset_kendaraan' => $finalKode,
                    'nama_kendaraan' => $namaKendaraan,
                    'tahun' => $tahun,
                    'register' => $register,
                    'merk_type' => $merkType,
                    'no_polisi' => $noPolisi,
                    'pemegang' => !empty($pemegang) ? $pemegang : null,
                    'no_mesin' => $noMesin,
                    'no_bpkb' => $noBpkb,
                    'pabrik' => $pabrik,
                    'no_rangka' => $noRangka,
                    'bahan' => $bahan,
                    'ukuran' => $ukuran,
                    'asal' => $asal,
                    'kondisi' => $kondisi,
                    'jumlah' => $jumlah,
                    'nilai' => $nilai,
                    'ket' => $ket,
                    'created_at' => now(),
                ]);

                $savedKendaraanCount++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Berhasil mengimpor data! ({$savedBarangCount} Aset Barang, {$savedKendaraanCount} Aset Kendaraan)",
                'summary' => [
                    'barang_count' => $savedBarangCount,
                    'kendaraan_count' => $savedKendaraanCount,
                ],
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengimpor data KIB: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function resetAll()
    {
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            AsetBarang::truncate();
            AsetKendaraan::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            return response()->json([
                'success' => true,
                'message' => 'Semua data inventaris (Aset Barang & Kendaraan) telah berhasil dihapus bersih.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data inventaris: ' . $e->getMessage(),
            ], 500);
        }
    }
}
