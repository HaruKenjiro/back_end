<?php

namespace App\Http\Controllers;

use App\Models\AsetBarang;
use App\Models\Pegawai;
use App\Models\Ruangan;
use App\Support\KodeGenerator;
use Illuminate\Http\Request;

class AsetBarangController extends Controller
{
    public function index(Request $request)
    {
        $query = AsetBarang::with('pegawai');

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nama_barang', 'like', "%{$search}%")
                    ->orWhere('nomor_register', 'like', "%{$search}%")
                    ->orWhere('merk_type', 'like', "%{$search}%")
                    ->orWhere('asal', 'like', "%{$search}%")
                    ->orWhere('ruangan', 'like', "%{$search}%")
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

        if ($request->filled('ruangan') && $request->query('ruangan') !== 'semua') {
            $query->where('ruangan', $request->query('ruangan'));
        }

        if ($request->filled('kode_pegawai') && $request->query('kode_pegawai') !== 'semua') {
            $query->where('kode_pegawai', $request->query('kode_pegawai'));
        }

        $perPage = (int) $request->query('per_page', 10);
        $paginated = $query->paginate($perPage);

        $data = collect($paginated->items())->map(function ($item) {
            return [
                'kode_barang' => $item->kode_barang,
                'nama_barang' => $item->nama_barang,
                'nomor_register' => $item->nomor_register,
                'merk_type' => $item->merk_type,
                'ruangan' => $item->ruangan ?? '-',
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
                'tahun' => (int) $item->tahun,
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
            'tahun_list' => AsetBarang::query()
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
        if (! $request->has('nilai') && $request->has('harga')) {
            $request->merge(['nilai' => $request->input('harga')]);
        }
        // Kode dibuat server jika dikosongkan (berurutan, tidak bentrok dengan kode yang ada)
        if (! $request->filled('kode_barang')) {
            $request->merge(['kode_barang' => KodeGenerator::next('aset_barang', 'kode_barang', 'BRG')]);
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
            'kode_barang' => 'required|string|max:50|unique:aset_barang,kode_barang',
            'nama_barang' => 'required|string|max:100',
            'nomor_register' => 'nullable|string|max:50',
            'merk_type' => 'nullable|string|max:50',
            'ruangan' => 'nullable|string|max:100',
            'kode_pegawai' => 'nullable|string|max:50|exists:pegawai,kode_pegawai',
            'pemegang' => 'nullable|string|max:100',
            'tahun' => 'nullable|integer',
            'bahan' => 'nullable|string|max:100',
            'ukuran' => 'nullable|string|max:50',
            'asal' => 'nullable|string|max:50',
            'kondisi' => 'required|string',
            'jumlah' => 'required|integer',
            'nilai' => 'required|numeric',
            'ket' => 'nullable|string',
        ]);

        $data = $request->all();

        if (empty($data['ruangan']) && ! empty($data['id_ruangan'])) {
            $r = Ruangan::where('id_ruangan', $data['id_ruangan'])->first();
            $data['ruangan'] = $r ? $r->nama_ruangan : $data['id_ruangan'];
        }
        if (! isset($data['nilai']) && isset($data['harga'])) {
            $data['nilai'] = $data['harga'];
        }

        // If kode_pegawai is not provided but pemegang (name/code) is provided, lookup pegawai
        if (empty($data['kode_pegawai']) && ! empty($data['pemegang']) && $data['pemegang'] !== '-') {
            $pegawai = Pegawai::where('kode_pegawai', $data['pemegang'])
                ->orWhere('nama_pegawai', $data['pemegang'])
                ->first();
            if ($pegawai) {
                $data['kode_pegawai'] = $pegawai->kode_pegawai;
            }
        }

        Ruangan::daftarkanJikaBaru($data['ruangan'] ?? null);
        $aset = AsetBarang::create($data);
        $aset->load('pegawai');

        return response()->json([
            'success' => true,
            'message' => 'Aset barang berhasil ditambahkan',
            'data' => $aset,
        ], 201);
    }

    public function update(Request $request, $kode)
    {
        $aset = AsetBarang::where('kode_barang', $kode)->first();

        if (! $aset) {
            return response()->json([
                'success' => false,
                'message' => 'Aset barang tidak ditemukan',
            ], 404);
        }

        $request->validate([
            'kode_barang' => 'sometimes|required|string|max:50|unique:aset_barang,kode_barang,'.$aset->kode_barang.',kode_barang',
            'nama_barang' => 'sometimes|required|string|max:100',
        ]);

        $data = $request->all();

        if (array_key_exists('id_ruangan', $data) && empty($data['ruangan'])) {
            $r = Ruangan::where('id_ruangan', $data['id_ruangan'])->first();
            $data['ruangan'] = $r ? $r->nama_ruangan : $data['id_ruangan'];
        }
        if (! isset($data['nilai']) && isset($data['harga'])) {
            $data['nilai'] = $data['harga'];
        }

        if (empty($data['ruangan']) && ! empty($data['id_ruangan'])) {
            $r = Ruangan::where('id_ruangan', $data['id_ruangan'])->first();
            $data['ruangan'] = $r ? $r->nama_ruangan : $data['id_ruangan'];
        }
        if (! isset($data['nilai']) && isset($data['harga'])) {
            $data['nilai'] = $data['harga'];
        }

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

        if (array_key_exists('ruangan', $data)) {
            Ruangan::daftarkanJikaBaru($data['ruangan']);
        }
        $aset->update($data);
        $aset->load('pegawai');

        return response()->json([
            'success' => true,
            'message' => 'Aset barang berhasil diperbarui',
            'data' => $aset,
        ]);
    }

    public function destroy($kode)
    {
        $aset = AsetBarang::where('kode_barang', $kode)->first();

        if (! $aset) {
            return response()->json([
                'success' => false,
                'message' => 'Aset barang tidak ditemukan',
            ], 404);
        }

        $aset->delete();

        return response()->json([
            'success' => true,
            'message' => 'Aset barang berhasil dihapus',
        ]);
    }

    public function exportCsv(Request $request)
    {
        $query = AsetBarang::with('pegawai');

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_barang', 'like', "%{$search}%")
                    ->orWhereHas('pegawai', function ($sub) use ($search) {
                        $sub->where('nama_pegawai', 'like', "%{$search}%");
                    });
            });
        }

        $items = $query->get();

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=aset_barang_'.date('Y-m-d').'.csv',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['Kode Barang', 'Nama Barang', 'Nomor Register', 'Merk/Type', 'Ruangan', 'Kode Pegawai', 'Pemegang/Pemakai', 'Tahun', 'Ukuran', 'Asal', 'Kondisi', 'Jumlah', 'Nilai', 'Keterangan'];

        $callback = function () use ($items, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($items as $item) {
                fputcsv($file, [
                    $item->kode_barang,
                    $item->nama_barang,
                    $item->nomor_register,
                    $item->merk_type,
                    $item->ruangan ?? '-',
                    $item->kode_pegawai ?? '-',
                    $item->pegawai ? $item->pegawai->nama_pegawai : '-',
                    $item->tahun,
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
