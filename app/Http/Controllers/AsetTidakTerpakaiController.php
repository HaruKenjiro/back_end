<?php

namespace App\Http\Controllers;

use App\Models\AsetBarang;
use App\Models\AsetKendaraan;
use App\Models\AsetTidakTerpakai;
use App\Support\KodeGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AsetTidakTerpakaiController extends Controller
{
    public function index(Request $request)
    {
        $query = AsetTidakTerpakai::query();

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_aset', 'like', "%{$search}%")
                    ->orWhere('nama_aset', 'like', "%{$search}%")
                    ->orWhere('ruangan_or_no_polisi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('jenis') && $request->query('jenis') !== 'semua') {
            $query->where('jenis_aset', $request->query('jenis'));
        }

        if ($request->filled('alasan') && $request->query('alasan') !== 'semua') {
            $query->where('alasan_penarikan', $request->query('alasan'));
        }

        $items = $query->get()->map(function ($item) {
            return [
                'id_pengalihan' => $item->id_pengalihan,
                'jenis_aset' => $item->jenis_aset,
                'kode_aset' => $item->kode_aset,
                'nama_aset' => $item->nama_aset,
                'ruangan_or_no_polisi' => $item->ruangan_or_no_polisi,
                'jumlah' => (int) $item->jumlah,
                'alasan_penarikan' => $item->alasan_penarikan,
                // Kirim Y-m-d apa adanya (objek tanggal akan diubah ke UTC dan mundur 1 hari di WIB)
                'tanggal_penarikan' => $item->tanggal_penarikan?->format('Y-m-d'),
                'status' => $item->status,
                'nilai_aset' => (float) $item->nilai_aset,
                'ket' => $item->ket,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

    public function store(Request $request)
    {
        // Catatan manual tanpa kode aset: buat kode sendiri (TT-001, ...) agar tidak
        // pernah tertukar dengan kode aset aktif di inventaris.
        if (! $request->filled('kode_aset')) {
            $request->merge(['kode_aset' => KodeGenerator::next('aset_tidak_terpakai', 'kode_aset', 'TT')]);
        }

        $request->validate([
            'jenis_aset' => 'required|string|in:Barang,Kendaraan',
            'kode_aset' => [
                'required', 'string', 'max:50',
                Rule::unique('aset_tidak_terpakai', 'kode_aset')->where('jenis_aset', $request->input('jenis_aset')),
            ],
            'alasan_penarikan' => 'required|string',
            'tanggal_penarikan' => 'required|date',
        ], [
            'kode_aset.unique' => 'Aset ini sudah tercatat sebagai aset tidak terpakai.',
        ]);

        // Catat penarikan & keluarkan aset dari inventaris aktif dalam satu transaksi,
        // supaya aset tidak tercatat di dua tempat sekaligus.
        $item = DB::transaction(function () use ($request) {
            $item = AsetTidakTerpakai::create([
                'id_pengalihan' => KodeGenerator::unique('un-'),
                'jenis_aset' => $request->jenis_aset,
                'kode_aset' => $request->kode_aset,
                'nama_aset' => $request->nama_aset,
                'ruangan_or_no_polisi' => $request->ruangan_or_no_polisi,
                'jumlah' => $request->input('jumlah', 1),
                'alasan_penarikan' => $request->alasan_penarikan,
                'tanggal_penarikan' => $request->tanggal_penarikan,
                'status' => $request->input('status', 'Dihapuskan'),
                'nilai_aset' => $request->input('nilai_aset', 0),
                'ket' => $request->ket,
            ]);

            if ($request->jenis_aset === 'Kendaraan') {
                AsetKendaraan::where('kode_aset_kendaraan', $request->kode_aset)->delete();
            } else {
                AsetBarang::where('kode_barang', $request->kode_aset)->delete();
            }

            return $item;
        });

        return response()->json([
            'success' => true,
            'message' => 'Penarikan aset berhasil dicatat',
            'data' => $item,
        ], 201);
    }

    /**
     * Ubah keterangan (termasuk foto) / status data aset tidak terpakai.
     */
    public function update(Request $request, $id)
    {
        $item = AsetTidakTerpakai::where('id_pengalihan', $id)->first();

        if (! $item) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $data = $request->validate([
            'ket' => 'nullable|string',
            'status' => 'sometimes|required|string|max:30',
            'alasan_penarikan' => 'sometimes|required|string|max:150',
        ]);

        $item->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Data aset tidak terpakai berhasil diperbarui',
            'data' => $item,
        ]);
    }

    public function destroy($id)
    {
        $item = AsetTidakTerpakai::where('id_pengalihan', $id)->first();

        if (! $item) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data aset tidak terpakai berhasil dihapus',
        ]);
    }

    public function exportCsv(Request $request)
    {
        $items = AsetTidakTerpakai::all();

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=aset_tidak_terpakai_'.date('Y-m-d').'.csv',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['ID Pengalihan', 'Jenis Aset', 'Kode Aset', 'Nama Aset', 'Ruangan / No Polisi', 'Jumlah', 'Alasan Penarikan', 'Tanggal Penarikan', 'Status', 'Nilai Aset', 'Keterangan'];

        $callback = function () use ($items, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($items as $item) {
                fputcsv($file, [
                    $item->id_pengalihan,
                    $item->jenis_aset,
                    $item->kode_aset,
                    $item->nama_aset,
                    $item->ruangan_or_no_polisi,
                    $item->jumlah,
                    $item->alasan_penarikan,
                    $item->tanggal_penarikan,
                    $item->status,
                    $item->nilai_aset,
                    $item->ket,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
