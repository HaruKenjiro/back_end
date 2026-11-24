<?php

namespace App\Http\Controllers;

use App\Models\AsetBarang;
use App\Models\AsetKendaraan;
use App\Models\PerencanaanPembelian;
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

        $request->validate([
            'kode_barang' => 'required|string|max:50|unique:aset_barang,kode_barang',
            'nama_barang' => 'required|string|max:100',
        ]);

        // Simpan aset & hapus rencana dalam satu transaksi (tidak bisa terimpor dua kali)
        $aset = DB::transaction(function () use ($request, $id) {
            $aset = AsetBarang::create($request->all());
            PerencanaanPembelian::where('id_rencana', $id)->delete();

            return $aset;
        });

        return response()->json([
            'success' => true,
            'message' => 'Berhasil dimasukkan ke Data Inventaris Barang',
            'data' => $aset,
        ], 201);
    }

    public function importKendaraan(Request $request, $id)
    {
        if ($error = $this->ensureApprovedPlan($id)) {
            return $error;
        }

        $request->validate([
            'kode_aset_kendaraan' => 'required|string|max:50|unique:aset_kendaraan,kode_aset_kendaraan',
            'nama_kendaraan' => 'required|string|max:100',
            'no_polisi' => 'required|string|max:50',
            ...AsetKendaraan::identityRules(),
        ]);

        // Simpan aset & hapus rencana dalam satu transaksi (tidak bisa terimpor dua kali)
        $kendaraan = DB::transaction(function () use ($request, $id) {
            $kendaraan = AsetKendaraan::create($request->all());
            PerencanaanPembelian::where('id_rencana', $id)->delete();

            return $kendaraan;
        });

        return response()->json([
            'success' => true,
            'message' => 'Berhasil dimasukkan ke Data Inventaris Kendaraan',
            'data' => $kendaraan,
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
