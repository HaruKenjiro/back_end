<?php

namespace App\Http\Controllers;

use App\Models\AsetKendaraan;
use App\Models\Pegawai;
use App\Support\KodeGenerator;
use Illuminate\Http\Request;

class AsetKendaraanController extends Controller
{
    public function index(Request $request)
    {
        $query = AsetKendaraan::with('pegawai');

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_aset_kendaraan', 'like', "%{$search}%")
                    ->orWhere('nama_kendaraan', 'like', "%{$search}%")
                    ->orWhere('no_polisi', 'like', "%{$search}%")
                    ->orWhere('merk_type', 'like', "%{$search}%")
                    ->orWhere('pabrik', 'like', "%{$search}%")
                    ->orWhere('asal', 'like', "%{$search}%")
                    ->orWhere('kode_pegawai', 'like', "%{$search}%")
                    ->orWhereHas('pegawai', function ($sub) use ($search) {
                        $sub->where('nama_pegawai', 'like', "%{$search}%")
                            ->orWhere('nip', 'like', "%{$search}%")
                            ->orWhere('jabatan', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('kondisi') && $request->query('kondisi') !== 'semua') {
            $query->where('kondisi', $request->query('kondisi'));
        }

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->query('tahun'));
        }

        if ($request->filled('kode_pegawai') && $request->query('kode_pegawai') !== 'semua') {
            $query->where('kode_pegawai', $request->query('kode_pegawai'));
        }

        $perPage = (int) $request->query('per_page', 10);
        $paginated = $query->paginate($perPage);

        $data = collect($paginated->items())->map(function ($item) {
            return [
                'kode_aset_kendaraan' => $item->kode_aset_kendaraan,
                'nama_kendaraan' => $item->nama_kendaraan,
                'tahun' => (int) $item->tahun,
                'register' => $item->register,
                'merk_type' => $item->merk_type,
                'no_polisi' => $item->no_polisi,
                'kode_pegawai' => $item->kode_pegawai,
                'pemegang' => $item->pegawai ? $item->pegawai->nama_pegawai : '-',
                'pegawai' => $item->pegawai ? [
                    'kode_pegawai' => $item->pegawai->kode_pegawai,
                    'nama_pegawai' => $item->pegawai->nama_pegawai,
                    'nip' => $item->pegawai->nip,
                    'nik' => $item->pegawai->nik,
                    'jabatan' => $item->pegawai->jabatan,
                    'ruangan' => $item->pegawai->ruangan,
                    'pangkat' => $item->pegawai->pangkat,
                    'no_hp' => $item->pegawai->no_hp,
                ] : null,
                'no_mesin' => $item->no_mesin,
                'no_bpkb' => $item->no_bpkb,
                'pabrik' => $item->pabrik,
                'no_rangka' => $item->no_rangka,
                'bahan' => $item->bahan,
                'ukuran' => $item->ukuran,
                'asal' => $item->asal,
                'kondisi' => $item->kondisi,
                'jumlah' => (int) $item->jumlah,
                'nilai' => (float) $item->nilai,
                'ket' => $item->ket,
                'created_at' => $item->created_at ? date('Y-m-d H:i:s', strtotime($item->created_at)) : null,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data,
            // Daftar tahun yang benar-benar ada di data (seluruh tabel, tanpa filter) untuk dropdown filter
            'tahun_list' => AsetKendaraan::query()
                ->whereNotNull('tahun')
                ->where('tahun', '>', 0)
                ->distinct()
                ->orderByDesc('tahun')
                ->pluck('tahun')
                ->map(fn ($t) => (int) $t)
                ->values(),
            'pagination' => [
                'current_page' => $paginated->currentPage(),
                'per_page' => $paginated->perPage(),
                'total_data' => $paginated->total(),
                'total_pages' => $paginated->lastPage(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        if (! $request->filled('no_polisi')) {
            $request->merge(['no_polisi' => '-']);
        }
        // Kode dibuat server jika dikosongkan (berurutan, tidak bentrok dengan kode yang ada)
        if (! $request->filled('kode_aset_kendaraan')) {
            $request->merge(['kode_aset_kendaraan' => KodeGenerator::next('aset_kendaraan', 'kode_aset_kendaraan', 'KND')]);
        }
        if (! $request->filled('kondisi')) {
            $request->merge(['kondisi' => 'Baik']);
        }
        if (! $request->filled('jumlah')) {
            $request->merge(['jumlah' => 1]);
        }
        if (! $request->has('nilai') || $request->input('nilai') === '' || is_null($request->input('nilai'))) {
            $request->merge(['nilai' => 0]);
        }

        $request->validate([
            'kode_aset_kendaraan' => 'required|string|max:50|unique:aset_kendaraan,kode_aset_kendaraan',
            'nama_kendaraan' => 'required|string|max:100',
            'no_polisi' => 'required|string|max:50',
            'kode_pegawai' => 'nullable|string|max:50|exists:pegawai,kode_pegawai',
            'pemegang' => 'nullable|string|max:100',
            'tahun' => 'nullable|integer',
            'register' => 'nullable|string|max:50',
            'merk_type' => 'nullable|string|max:50',
            'no_mesin' => 'nullable|string|max:50',
            'no_bpkb' => 'nullable|string|max:50',
            'pabrik' => 'nullable|string|max:50',
            'no_rangka' => 'nullable|string|max:50',
            'bahan' => 'nullable|string|max:100',
            'ukuran' => 'nullable|string|max:50',
            'asal' => 'nullable|string|max:50',
            'kondisi' => 'required|string',
            'jumlah' => 'required|integer',
            'nilai' => 'required|numeric',
            'ket' => 'nullable|string',
        ]);

        $data = $request->all();

        // If kode_pegawai is not provided but pemegang (name/code) is provided, lookup pegawai
        if (empty($data['kode_pegawai']) && ! empty($data['pemegang']) && $data['pemegang'] !== '-') {
            $pegawai = Pegawai::where('kode_pegawai', $data['pemegang'])
                ->orWhere('nama_pegawai', $data['pemegang'])
                ->first();
            if ($pegawai) {
                $data['kode_pegawai'] = $pegawai->kode_pegawai;
            }
        }

        $request->validate(AsetKendaraan::identityRules());

        $kendaraan = AsetKendaraan::create($data);
        $kendaraan->load('pegawai');

        return response()->json([
            'success' => true,
            'message' => 'Aset kendaraan berhasil ditambahkan',
            'data' => $kendaraan,
        ], 201);
    }

    public function update(Request $request, $kode)
    {
        $kendaraan = AsetKendaraan::where('kode_aset_kendaraan', $kode)->first();

        if (! $kendaraan) {
            return response()->json([
                'success' => false,
                'message' => 'Aset kendaraan tidak ditemukan',
            ], 404);
        }

        $request->validate([
            'kode_aset_kendaraan' => 'sometimes|required|string|max:50|unique:aset_kendaraan,kode_aset_kendaraan,'.$kendaraan->kode_aset_kendaraan.',kode_aset_kendaraan',
            'nama_kendaraan' => 'sometimes|required|string|max:100',
            ...AsetKendaraan::identityRules($kendaraan->kode_aset_kendaraan),
        ]);

        $data = $request->all();

        // If kode_pegawai is not provided but pemegang is provided, lookup pegawai
        if (array_key_exists('pemegang', $data) && empty($data['kode_pegawai'])) {
            if (! empty($data['pemegang']) && $data['pemegang'] !== '-') {
                $pegawai = Pegawai::where('kode_pegawai', $data['pemegang'])
                    ->orWhere('nama_pegawai', $data['pemegang'])
                    ->first();
                $data['kode_pegawai'] = $pegawai ? $pegawai->kode_pegawai : null;
            } else {
                $data['kode_pegawai'] = null;
            }
        }

        $kendaraan->update($data);
        $kendaraan->load('pegawai');

        return response()->json([
            'success' => true,
            'message' => 'Aset kendaraan berhasil diperbarui',
            'data' => $kendaraan,
        ]);
    }

    public function destroy($kode)
    {
        $kendaraan = AsetKendaraan::where('kode_aset_kendaraan', $kode)->first();

        if (! $kendaraan) {
            return response()->json([
                'success' => false,
                'message' => 'Aset kendaraan tidak ditemukan',
            ], 404);
        }

        $kendaraan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Aset kendaraan berhasil dihapus',
        ]);
    }

    public function exportCsv(Request $request)
    {
        $query = AsetKendaraan::with('pegawai');

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_kendaraan', 'like', "%{$search}%")
                    ->orWhere('kode_aset_kendaraan', 'like', "%{$search}%")
                    ->orWhereHas('pegawai', function ($sub) use ($search) {
                        $sub->where('nama_pegawai', 'like', "%{$search}%");
                    });
            });
        }

        $items = $query->get();

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=aset_kendaraan_'.date('Y-m-d').'.csv',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['Kode Kendaraan', 'Nama Kendaraan', 'Tahun', 'Register', 'Merk/Type', 'No Polisi', 'Kode Pegawai', 'Pemegang/Pemakai', 'No Mesin', 'No BPKB', 'Pabrik', 'No Rangka', 'Bahan', 'Ukuran', 'Asal', 'Kondisi', 'Jumlah', 'Nilai', 'Keterangan'];

        $callback = function () use ($items, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($items as $item) {
                fputcsv($file, [
                    $item->kode_aset_kendaraan,
                    $item->nama_kendaraan,
                    $item->tahun,
                    $item->register,
                    $item->merk_type,
                    $item->no_polisi,
                    $item->kode_pegawai ?? '-',
                    $item->pegawai ? $item->pegawai->nama_pegawai : '-',
                    $item->no_mesin,
                    $item->no_bpkb,
                    $item->pabrik,
                    $item->no_rangka,
                    $item->bahan,
                    $item->ukuran,
                    $item->asal,
                    $item->kondisi,
                    $item->jumlah,
                    $item->nilai,
                    $item->ket,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
