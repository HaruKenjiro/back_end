<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use App\Rules\UniqueIfFilled;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    /**
     * Tampilkan semua daftar ruangan
     */
    public function index(Request $request)
    {
        $query = Ruangan::query();

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_ruangan', 'like', "%{$search}%")
                    ->orWhere('id_ruangan', 'like', "%{$search}%")
                    ->orWhere('gedung', 'like', "%{$search}%")
                    ->orWhere('penanggung_jawab', 'like', "%{$search}%");
            });
        }

        $items = $query->orderBy('nama_ruangan', 'asc')->get();

        return response()->json([
            'success' => true,
            'data' => $items,
            'total' => $items->count(),
        ]);
    }

    /**
     * Tambah ruangan baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_ruangan' => ['required', 'string', 'max:150', new UniqueIfFilled('ruangan', 'nama_ruangan')],
            'gedung' => 'nullable|string|max:100',
            'lantai' => 'nullable|string|max:50',
            'penanggung_jawab' => 'nullable|string|max:100',
            'ket' => 'nullable|string',
        ]);

        $idRuangan = $request->input('id_ruangan');
        if (empty($idRuangan)) {
            $count = Ruangan::count();
            $nextNum = $count + 1;
            do {
                $idRuangan = sprintf('RNG-%03d', $nextNum);
                $nextNum++;
            } while (Ruangan::where('id_ruangan', $idRuangan)->exists());
        }

        $ruangan = Ruangan::create([
            'id_ruangan' => $idRuangan,
            'nama_ruangan' => $request->nama_ruangan,
            'gedung' => $request->input('gedung', 'Gedung Utama'),
            'lantai' => $request->input('lantai', 'Lantai 1'),
            'penanggung_jawab' => $request->penanggung_jawab,
            'ket' => $request->ket,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ruangan berhasil ditambahkan ke database',
            'data' => $ruangan,
        ], 201);
    }

    /**
     * Detail ruangan
     */
    public function show($id)
    {
        $ruangan = Ruangan::where('id_ruangan', $id)->first();

        if (! $ruangan) {
            return response()->json([
                'success' => false,
                'message' => 'Ruangan tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $ruangan,
        ]);
    }

    /**
     * Perbarui data ruangan
     */
    public function update(Request $request, $id)
    {
        $ruangan = Ruangan::where('id_ruangan', $id)->first();

        if (! $ruangan) {
            return response()->json([
                'success' => false,
                'message' => 'Ruangan tidak ditemukan',
            ], 404);
        }

        $request->validate([
            'nama_ruangan' => ['sometimes', 'required', 'string', 'max:150', new UniqueIfFilled('ruangan', 'nama_ruangan', $ruangan->id_ruangan, 'id_ruangan')],
            'gedung' => 'nullable|string|max:100',
            'lantai' => 'nullable|string|max:50',
            'penanggung_jawab' => 'nullable|string|max:100',
            'ket' => 'nullable|string',
        ]);

        $ruangan->update($request->only([
            'nama_ruangan',
            'gedung',
            'lantai',
            'penanggung_jawab',
            'ket',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Data ruangan berhasil diperbarui',
            'data' => $ruangan,
        ]);
    }

    /**
     * Hapus ruangan
     */
    public function destroy($id)
    {
        $ruangan = Ruangan::where('id_ruangan', $id)->first();

        if (! $ruangan) {
            return response()->json([
                'success' => false,
                'message' => 'Ruangan tidak ditemukan',
            ], 404);
        }

        $ruangan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Ruangan berhasil dihapus dari database',
        ]);
    }
}
