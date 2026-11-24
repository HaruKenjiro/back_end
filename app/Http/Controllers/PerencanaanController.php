<?php

namespace App\Http\Controllers;

use App\Models\AsetBarang;
use App\Models\AsetKendaraan;
use App\Models\PerencanaanPembelian;
use App\Models\Ruangan;
use App\Rules\UniqueIfFilled;
use App\Support\KodeGenerator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerencanaanController extends Controller
{
    public function index(Request $request)
    {
        $query = PerencanaanPembelian::query();

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where('nama_barang', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->query('prioritas'));
        }

        $all = $query->get();

        $barang = $all->where('jenis', 'Barang')->values()->map(function ($item) {
            return [
                'id_rencana' => $item->id_rencana,
                'jenis' => 'Barang',
                'nama_barang' => $item->nama_barang,
                'estimasi_harga' => (float) $item->estimasi_harga,
                'jumlah' => (int) $item->jumlah,
                'prioritas' => $item->prioritas,
                'status' => $item->status,
                'kategori' => $item->kategori,
                'ruangan_alokasi' => $item->ruangan_alokasi ?? '-',
            ];
        });

        $kendaraan = $all->where('jenis', 'Kendaraan')->values()->map(function ($item) {
            return [
                'id_rencana' => $item->id_rencana,
                'jenis' => 'Kendaraan',
                'nama_kendaraan' => $item->nama_barang,
                'estimasi_harga' => (float) $item->estimasi_harga,
                'jumlah' => (int) $item->jumlah,
                'prioritas' => $item->prioritas,
                'status' => $item->status,
                'merk_type' => $item->kategori,
                'pabrik' => $item->pabrik,
                'kegunaan_dinas' => $item->kegunaan_dinas,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'barang' => $barang,
                'kendaraan' => $kendaraan,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $jenis = $request->input('jenis', 'Barang');
        $idRencana = KodeGenerator::unique($jenis === 'Kendaraan' ? 'rk-' : 'rb-');

        $namaBarang = $jenis === 'Kendaraan'
            ? $request->input('nama_kendaraan')
            : $request->input('nama_barang');

        $kategori = $jenis === 'Kendaraan'
            ? $request->input('merk_type')
            : $request->input('kategori');

        $ruanganAlokasi = $request->input('ruangan_alokasi') ?? $request->input('ruangan') ?? $request->input('id_ruangan');
        Ruangan::daftarkanJikaBaru($ruanganAlokasi);

        $rencana = PerencanaanPembelian::create([
            'id_rencana' => $idRencana,
            'jenis' => $jenis,
            'nama_barang' => $namaBarang,
            'estimasi_harga' => $request->input('estimasi_harga', 0),
            'jumlah' => $request->input('jumlah', 1),
            'prioritas' => $request->input('prioritas', 'Medium'),
            'status' => $request->input('status', 'Menunggu Persetujuan'),
            'kategori' => $kategori,
            'ruangan_alokasi' => $ruanganAlokasi,
            'pabrik' => $request->input('pabrik'),
            'kegunaan_dinas' => $request->input('kegunaan_dinas'),
            'dibuat_pada' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Rencana pembelian berhasil ditambahkan',
            'data' => $rencana,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $rencana = PerencanaanPembelian::where('id_rencana', $id)->first();

        if (! $rencana) {
            return response()->json([
                'success' => false,
                'message' => 'Rencana tidak ditemukan',
            ], 404);
        }

        $jenis = $request->input('jenis', $rencana->jenis);
        $namaBarang = $request->input('nama_barang') ?? $request->input('nama_kendaraan') ?? $rencana->nama_barang;
        $kategori = $request->input('kategori') ?? $request->input('merk_type') ?? $rencana->kategori;
        $ruanganAlokasi = $request->input('ruangan_alokasi') ?? $request->input('ruangan') ?? $request->input('id_ruangan') ?? $rencana->ruangan_alokasi;
        Ruangan::daftarkanJikaBaru($ruanganAlokasi);

        $rencana->update([
            'jenis' => $jenis,
            'nama_barang' => $namaBarang,
            'estimasi_harga' => $request->input('estimasi_harga', $rencana->estimasi_harga),
            'jumlah' => $request->input('jumlah', $rencana->jumlah),
            'prioritas' => $request->input('prioritas', $rencana->prioritas),
            'status' => $request->input('status', $rencana->status),
            'kategori' => $kategori,
            'ruangan_alokasi' => $ruanganAlokasi,
            'pabrik' => $request->input('pabrik', $rencana->pabrik),
            'kegunaan_dinas' => $request->input('kegunaan_dinas', $rencana->kegunaan_dinas),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Rencana pembelian berhasil diperbarui',
            'data' => $rencana,
        ]);
    }

    public function destroy($id)
    {
        $rencana = PerencanaanPembelian::where('id_rencana', $id)->first();

        if (! $rencana) {
            return response()->json([
                'success' => false,
                'message' => 'Rencana tidak ditemukan',
            ], 404);
        }

        $rencana->delete();

        return response()->json([
            'success' => true,
            'message' => 'Rencana pembelian berhasil dihapus',
        ]);
    }

    public function validasi(Request $request, $id)
    {
        $rencana = PerencanaanPembelian::where('id_rencana', $id)->first();

        if (! $rencana) {
            return response()->json([
                'success' => false,
                'message' => 'Rencana tidak ditemukan',
            ], 404);
        }

        $request->validate([
            'status' => 'sometimes|required|in:Disetujui,Menunggu Persetujuan,Ditolak',
            'jumlah_disetujui' => 'nullable|integer|min:1|max:'.max(1, (int) $rencana->jumlah),
        ], [
            'jumlah_disetujui.min' => 'Jumlah disetujui minimal 1 unit.',
            'jumlah_disetujui.max' => 'Jumlah disetujui tidak boleh melebihi :max unit yang direncanakan.',
        ]);

        $status = $request->input('status', 'Disetujui');

        if ($rencana->status === 'Ditolak' && $status === 'Disetujui') {
            return response()->json([
                'success' => false,
                'message' => 'Rencana ini sudah ditolak dan tidak dapat disetujui.',
            ], 422);
        }

        $jumlahDisetujui = (int) ($request->input('jumlah_disetujui') ?? $rencana->jumlah);
        $jumlahDitolak = (int) $rencana->jumlah - $jumlahDisetujui;

        // Disetujui sebagian (mis. 2 dari 3 unit karena dana terbatas):
        // baris asli = unit disetujui, sisa unit dicatat sebagai baris baru berstatus Ditolak.
        $ditolak = DB::transaction(function () use ($rencana, $status, $jumlahDisetujui, $jumlahDitolak) {
            $ditolak = null;

            if ($status === 'Disetujui' && $jumlahDitolak > 0) {
                $ditolak = $rencana->replicate();
                $ditolak->id_rencana = KodeGenerator::unique($rencana->jenis === 'Kendaraan' ? 'rk-' : 'rb-');
                $ditolak->jumlah = $jumlahDitolak;
                $ditolak->status = 'Ditolak';
                $ditolak->save();

                $rencana->jumlah = $jumlahDisetujui;
            }

            $rencana->status = $status;
            $rencana->save();

            return $ditolak;
        });

        return response()->json([
            'success' => true,
            'message' => $ditolak
                ? "{$jumlahDisetujui} unit disetujui, {$jumlahDitolak} unit ditolak"
                : 'Rencana pembelian telah divalidasi/disetujui',
            'data' => $rencana,
            'ditolak' => $ditolak,
        ]);
    }

    public function importBarang(Request $request, $id)
    {
        if ($error = $this->ensureApprovedPlan($id)) {
            return $error;
        }

        $rencana = PerencanaanPembelian::find($id);
        $jumlah = max(1, (int) $rencana->jumlah);

        // Setiap unit dicatat sebagai satu baris aset dengan kode & register sendiri
        $request->validate([
            'nama_barang' => 'required|string|max:100',
            'units' => 'required|array|size:'.$jumlah,
            'units.*.kode_barang' => 'required|string|max:50|distinct:ignore_case|unique:aset_barang,kode_barang',
            'units.*.nomor_register' => 'nullable|string|max:50|distinct:ignore_case',
        ], [
            'units.required' => 'Data unit wajib diisi.',
            'units.size' => 'Jumlah unit harus sama dengan jumlah rencana (:size unit).',
            'units.*.kode_barang.required' => 'Kode barang unit :position wajib diisi.',
            'units.*.kode_barang.distinct' => 'Kode barang unit :position sama dengan unit lain.',
            'units.*.kode_barang.unique' => 'Kode barang unit :position sudah dipakai di Data Inventaris.',
            'units.*.nomor_register.distinct' => 'Nomor register unit :position sama dengan unit lain.',
        ]);

        $shared = $request->except(['units', 'jumlah', 'kode_barang', 'nomor_register']);

        $asets = DB::transaction(function () use ($request, $shared, $id) {
            Ruangan::daftarkanJikaBaru($shared['ruangan'] ?? null);
            $asets = [];
            foreach ($request->input('units') as $unit) {
                $asets[] = AsetBarang::create([
                    ...$shared,
                    'kode_barang' => trim($unit['kode_barang']),
                    'nomor_register' => trim((string) ($unit['nomor_register'] ?? '')) ?: '-',
                    'jumlah' => 1,
                ]);
            }
            PerencanaanPembelian::where('id_rencana', $id)->delete();

            return $asets;
        });

        return response()->json([
            'success' => true,
            'message' => count($asets).' unit berhasil dimasukkan ke Data Inventaris Barang',
            'data' => $asets,
        ], 201);
    }

    public function importKendaraan(Request $request, $id)
    {
        if ($error = $this->ensureApprovedPlan($id)) {
            return $error;
        }

        $rencana = PerencanaanPembelian::find($id);
        $jumlah = max(1, (int) $rencana->jumlah);

        // Setiap kendaraan dicatat terpisah dengan identitasnya sendiri
        $request->validate([
            'nama_kendaraan' => 'required|string|max:100',
            'units' => 'required|array|size:'.$jumlah,
            'units.*.kode_aset_kendaraan' => 'required|string|max:50|distinct:ignore_case|unique:aset_kendaraan,kode_aset_kendaraan',
            'units.*.no_polisi' => ['required', 'string', 'max:50', 'distinct:ignore_case', new UniqueIfFilled('aset_kendaraan', 'no_polisi')],
            'units.*.no_rangka' => ['nullable', 'string', 'max:50', 'distinct:ignore_case', new UniqueIfFilled('aset_kendaraan', 'no_rangka')],
            'units.*.no_mesin' => ['nullable', 'string', 'max:50', 'distinct:ignore_case', new UniqueIfFilled('aset_kendaraan', 'no_mesin')],
            'units.*.no_bpkb' => ['nullable', 'string', 'max:50', 'distinct:ignore_case', new UniqueIfFilled('aset_kendaraan', 'no_bpkb')],
            'units.*.register' => 'nullable|string|max:50|distinct:ignore_case',
        ], [
            'units.required' => 'Data unit wajib diisi.',
            'units.size' => 'Jumlah unit harus sama dengan jumlah rencana (:size unit).',
            'units.*.kode_aset_kendaraan.required' => 'Kode kendaraan unit :position wajib diisi.',
            'units.*.kode_aset_kendaraan.distinct' => 'Kode kendaraan unit :position sama dengan unit lain.',
            'units.*.kode_aset_kendaraan.unique' => 'Kode kendaraan unit :position sudah dipakai di Data Inventaris.',
            'units.*.no_polisi.required' => 'Nomor polisi unit :position wajib diisi.',
            'units.*.no_polisi.distinct' => 'Nomor polisi unit :position sama dengan unit lain.',
            'units.*.no_rangka.distinct' => 'Nomor rangka unit :position sama dengan unit lain.',
            'units.*.no_mesin.distinct' => 'Nomor mesin unit :position sama dengan unit lain.',
            'units.*.no_bpkb.distinct' => 'Nomor BPKB unit :position sama dengan unit lain.',
            'units.*.register.distinct' => 'Nomor register unit :position sama dengan unit lain.',
        ], [
            'units.*.no_polisi' => 'Nomor polisi unit :position',
            'units.*.no_rangka' => 'Nomor rangka unit :position',
            'units.*.no_mesin' => 'Nomor mesin unit :position',
            'units.*.no_bpkb' => 'Nomor BPKB unit :position',
        ]);

        $shared = $request->except(['units', 'jumlah', 'kode_aset_kendaraan', 'no_polisi', 'no_rangka', 'no_mesin', 'no_bpkb', 'register']);

        $kendaraans = DB::transaction(function () use ($request, $shared, $id) {
            $kendaraans = [];
            foreach ($request->input('units') as $unit) {
                $isi = fn (string $key) => trim((string) ($unit[$key] ?? '')) ?: '-';
                $kendaraans[] = AsetKendaraan::create([
                    ...$shared,
                    'kode_aset_kendaraan' => trim($unit['kode_aset_kendaraan']),
                    'no_polisi' => trim($unit['no_polisi']),
                    'no_rangka' => $isi('no_rangka'),
                    'no_mesin' => $isi('no_mesin'),
                    'no_bpkb' => $isi('no_bpkb'),
                    'register' => $isi('register'),
                    'jumlah' => 1,
                ]);
            }
            PerencanaanPembelian::where('id_rencana', $id)->delete();

            return $kendaraans;
        });

        return response()->json([
            'success' => true,
            'message' => count($kendaraans).' unit berhasil dimasukkan ke Data Inventaris Kendaraan',
            'data' => $kendaraans,
        ], 201);
    }

    /**
     * Rencana harus ada dan sudah disetujui sebelum dimasukkan ke inventaris.
     */
    private function ensureApprovedPlan(string $id): ?JsonResponse
    {
        $rencana = PerencanaanPembelian::find($id);

        if (! $rencana) {
            return response()->json([
                'success' => false,
                'message' => 'Rencana tidak ditemukan (mungkin sudah dimasukkan ke inventaris).',
            ], 404);
        }

        if ($rencana->status !== 'Disetujui') {
            return response()->json([
                'success' => false,
                'message' => 'Rencana harus disetujui terlebih dahulu.',
            ], 422);
        }

        return null;
    }
}
