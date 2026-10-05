<?php

namespace App\Http\Controllers;

use App\Models\AsetTidakTerpakai;
use Illuminate\Http\Request;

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
                'tanggal_penarikan' => $item->tanggal_penarikan,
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
        $request->validate([
            'jenis_aset' => 'required|string',
            'kode_aset' => 'required|string',
            'alasan_penarikan' => 'required|string',
            'tanggal_penarikan' => 'required|date',
        ]);

        $idPengalihan = 'un-' . time() . rand(10, 99);

        $item = AsetTidakTerpakai::create([
            'id_pengalihan' => $idPengalihan,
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

        return response()->json([
            'success' => true,
            'message' => 'Penarikan aset berhasil dicatat',
            'data' => $item,
        ], 201);
    }

    public function destroy($id)
    {
        $item = AsetTidakTerpakai::where('id_pengalihan', $id)->first();

        if (!$item) {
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
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=aset_tidak_terpakai_" . date('Y-m-d') . ".csv",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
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
