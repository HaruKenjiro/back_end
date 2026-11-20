<?php

namespace App\Http\Controllers;

use App\Models\Persediaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PersediaanController extends Controller
{
    /**
     * Tampilkan data persediaan dengan filter periode & pencarian
     */
    public function index(Request $request)
    {
        $query = Persediaan::query();

        // Filter Tahun
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->query('tahun'));
        }

        // Filter Tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->query('tanggal'));
        }

        // Filter Periode (Opsional untuk kompatibilitas backward)
        if ($request->filled('periode') && $request->query('periode') !== 'semua') {
            $query->where('periode', $request->query('periode'));
        }

        // Filter Pencarian (Kode atau Nama Barang)
        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nama_barang', 'like', "%{$search}%")
                    ->orWhere('satuan', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        // Ambil data terurut
        $items = $query->orderBy('tanggal', 'desc')->orderBy('kode_barang', 'asc')->get();

        // Hitung Grand Total untuk bagian footer tabel
        $summary = [
            'total_saldo_awal_qty' => $items->sum('saldo_awal_qty'),
            'total_saldo_awal_rp' => (float) $items->sum('saldo_awal_rp'),
            'total_tambah_qty' => $items->sum('tambah_qty'),
            'total_tambah_rp' => (float) $items->sum('tambah_rp'),
            'total_kurang_qty' => $items->sum('kurang_qty'),
            'total_kurang_rp' => (float) $items->sum('kurang_rp'),
            'total_saldo_akhir_qty' => $items->sum('saldo_akhir_qty'),
            'total_saldo_akhir_rp' => (float) $items->sum('saldo_akhir_rp'),
        ];

        return response()->json([
            'success' => true,
            'data' => $items,
            'summary' => $summary,
            'total' => $items->count(),
        ]);
    }

    /**
     * Ambil daftar periode & tahun yang tersedia untuk opsi dropdown filter
     */
    public function getPeriodeList()
    {
        $list = Persediaan::select('tahun', 'periode')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->orderBy('periode', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $list,
        ]);
    }

    /**
     * Simpan 1 baris persediaan baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'nullable|date',
            'tahun' => 'nullable|integer',
            'periode' => 'nullable|string|max:50',
            'kode_barang' => 'required|string|max:50',
            'nama_barang' => 'required|string|max:150',
            'satuan' => 'required|string|max:30',
            'saldo_awal_qty' => 'nullable|integer|min:0',
            'saldo_awal_rp' => 'nullable|numeric|min:0',
            'tambah_qty' => 'nullable|integer|min:0',
            'tambah_rp' => 'nullable|numeric|min:0',
            'kurang_qty' => 'nullable|integer|min:0',
            'kurang_rp' => 'nullable|numeric|min:0',
            'saldo_akhir_qty' => 'nullable|integer',
            'saldo_akhir_rp' => 'nullable|numeric',
            'keterangan' => 'nullable|string',
        ]);

        if (empty($validated['tanggal'])) {
            $validated['tanggal'] = date('Y-m-d');
        }
        if (empty($validated['tahun'])) {
            $validated['tahun'] = (int) date('Y', strtotime($validated['tanggal']));
        }

        $this->ensureNotDuplicate($validated['kode_barang'], $validated['tanggal']);

        $item = Persediaan::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data persediaan berhasil ditambahkan',
            'data' => $item,
        ], 201);
    }

    /**
     * Simpan banyak baris sekaligus (Batch / Import)
     */
    public function batchStore(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'mode' => 'nullable|string|in:upsert,replace,append',
            'items.*.tanggal' => 'nullable|date',
            'items.*.tahun' => 'nullable|integer',
            'items.*.periode' => 'nullable|string|max:50',
            'items.*.kode_barang' => 'required|string|max:50',
            'items.*.nama_barang' => 'required|string|max:150',
            'items.*.satuan' => 'required|string|max:30',
            'items.*.saldo_awal_qty' => 'nullable|integer',
            'items.*.saldo_awal_rp' => 'nullable|numeric',
            'items.*.tambah_qty' => 'nullable|integer',
            'items.*.tambah_rp' => 'nullable|numeric',
            'items.*.kurang_qty' => 'nullable|integer',
            'items.*.kurang_rp' => 'nullable|numeric',
            'items.*.saldo_akhir_qty' => 'nullable|integer',
            'items.*.saldo_akhir_rp' => 'nullable|numeric',
            'items.*.keterangan' => 'nullable|string',
        ]);

        $mode = $request->input('mode', 'upsert');

        DB::beginTransaction();
        try {
            if ($mode === 'replace') {
                Persediaan::truncate();
            }

            $savedItems = [];
            foreach ($request->input('items') as $row) {
                if (empty($row['tanggal'])) {
                    $row['tanggal'] = date('Y-m-d');
                }
                if (empty($row['tahun'])) {
                    $row['tahun'] = (int) date('Y', strtotime($row['tanggal']));
                }

                if ($mode === 'upsert') {
                    // Cek kode_barang + tanggal agar tidak terjadi data terdobel
                    $existing = Persediaan::where('kode_barang', $row['kode_barang'])
                        ->whereDate('tanggal', $row['tanggal'])
                        ->first();

                    if ($existing) {
                        $existing->update($row);
                        $savedItems[] = $existing;
                    } else {
                        $savedItems[] = Persediaan::create($row);
                    }
                } else {
                    $savedItems[] = Persediaan::create($row);
                }
            }
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => count($savedItems).' data persediaan berhasil diproses ('.$mode.')',
                'data' => $savedItems,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Detail 1 data persediaan
     */
    public function show($id)
    {
        $item = Persediaan::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $item,
        ]);
    }

    /**
     * Update data persediaan
     */
    public function update(Request $request, $id)
    {
        $item = Persediaan::findOrFail($id);

        $validated = $request->validate([
            'tanggal' => 'nullable|date',
            'tahun' => 'sometimes|nullable|integer',
            'periode' => 'sometimes|nullable|string|max:50',
            'kode_barang' => 'sometimes|required|string|max:50',
            'nama_barang' => 'sometimes|required|string|max:150',
            'satuan' => 'sometimes|required|string|max:30',
            'saldo_awal_qty' => 'nullable|integer',
            'saldo_awal_rp' => 'nullable|numeric',
            'tambah_qty' => 'nullable|integer',
            'tambah_rp' => 'nullable|numeric',
            'kurang_qty' => 'nullable|integer',
            'kurang_rp' => 'nullable|numeric',
            'saldo_akhir_qty' => 'nullable|integer',
            'saldo_akhir_rp' => 'nullable|numeric',
            'keterangan' => 'nullable|string',
        ]);

        if (isset($validated['tanggal']) && empty($validated['tahun'])) {
            $validated['tahun'] = (int) date('Y', strtotime($validated['tanggal']));
        }

        $this->ensureNotDuplicate(
            $validated['kode_barang'] ?? $item->kode_barang,
            $validated['tanggal'] ?? $item->tanggal,
            $item->id,
        );

        $item->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data persediaan berhasil diperbarui',
            'data' => $item,
        ]);
    }

    /**
     * Hapus data persediaan
     */
    public function destroy($id)
    {
        $item = Persediaan::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data persediaan berhasil dihapus',
        ]);
    }

    /**
     * Satu kode barang hanya boleh punya satu baris persediaan per tanggal.
     */
    private function ensureNotDuplicate(string $kodeBarang, mixed $tanggal, ?int $ignoreId = null): void
    {
        validator(
            ['kode_barang' => $kodeBarang],
            ['kode_barang' => [
                Rule::unique('persediaan', 'kode_barang')
                    ->where(fn ($q) => $q->whereDate('tanggal', $tanggal))
                    ->ignore($ignoreId),
            ]],
            ['kode_barang.unique' => 'Barang dengan kode ":input" sudah tercatat pada tanggal ini.'],
        )->validate();
    }
}
