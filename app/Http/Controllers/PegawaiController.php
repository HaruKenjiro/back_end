<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Ruangan;
use App\Rules\UniqueIfFilled;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index(Request $request)
    {
        $query = Pegawai::query();

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_pegawai', 'like', "%{$search}%")
                    ->orWhere('nama_pegawai', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%")
                    ->orWhere('ruangan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('ruangan') && $request->query('ruangan') !== 'semua') {
            $query->where('ruangan', $request->query('ruangan'));
        }

        if ($request->filled('jabatan') && $request->query('jabatan') !== 'semua') {
            $query->where('jabatan', $request->query('jabatan'));
        }

        $perPageParam = $request->query('per_page', 10);

        if ($perPageParam === 'all' || (int) $perPageParam <= 0) {
            $items = $query->orderBy('nama_pegawai', 'asc')->get();

            return response()->json([
                'success' => true,
                'data' => $items,
                'total' => $items->count(),
            ]);
        }

        $perPage = (int) $perPageParam;
        $paginated = $query->orderBy('kode_pegawai', 'asc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $paginated->items(),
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
        // Auto-generate kode_pegawai if not provided
        if (! $request->filled('kode_pegawai')) {
            $last = Pegawai::orderBy('kode_pegawai', 'desc')->first();
            $nextNum = 1;
            if ($last && preg_match('/PGW-(\d+)/', $last->kode_pegawai, $m)) {
                $nextNum = (int) $m[1] + 1;
            } else {
                $count = Pegawai::count();
                $nextNum = $count + 1;
            }
            $request->merge(['kode_pegawai' => sprintf('PGW-%03d', $nextNum)]);
        }

        $request->validate([
            'kode_pegawai' => 'required|string|max:50|unique:pegawai,kode_pegawai',
            'nama_pegawai' => 'required|string|max:100',
            'nip' => ['nullable', 'string', 'max:50', new UniqueIfFilled('pegawai', 'nip')],
            'nik' => ['nullable', 'string', 'max:50', new UniqueIfFilled('pegawai', 'nik')],
            'jabatan' => 'nullable|string|max:100',
            'ruangan' => 'nullable|string|max:100',
            'pangkat' => 'nullable|string|max:50',
            'no_hp' => 'nullable|string|max:50',
            'ket' => 'nullable|string',
        ]);

        Ruangan::daftarkanJikaBaru($request->input('ruangan'));

        $pegawai = Pegawai::create([
            'kode_pegawai' => $request->kode_pegawai,
            'nama_pegawai' => $request->nama_pegawai,
            'nip' => $request->nip,
            'nik' => $request->nik,
            'jabatan' => $request->jabatan,
            'ruangan' => $request->ruangan,
            'pangkat' => $request->pangkat,
            'no_hp' => $request->no_hp,
            'ket' => $request->ket,
            'created_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data pegawai / pemakai berhasil ditambahkan',
            'data' => $pegawai,
        ], 201);
    }

    public function show($kode)
    {
        $pegawai = Pegawai::where('kode_pegawai', $kode)->first();

        if (! $pegawai) {
            return response()->json([
                'success' => false,
                'message' => 'Data pegawai tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $pegawai,
        ]);
    }

    public function update(Request $request, $kode)
    {
        $pegawai = Pegawai::where('kode_pegawai', $kode)->first();

        if (! $pegawai) {
            return response()->json([
                'success' => false,
                'message' => 'Data pegawai tidak ditemukan',
            ], 404);
        }

        $request->validate([
            'nama_pegawai' => 'sometimes|required|string|max:100',
            'nip' => ['nullable', 'string', 'max:50', new UniqueIfFilled('pegawai', 'nip', $pegawai->kode_pegawai, 'kode_pegawai')],
            'nik' => ['nullable', 'string', 'max:50', new UniqueIfFilled('pegawai', 'nik', $pegawai->kode_pegawai, 'kode_pegawai')],
            'jabatan' => 'nullable|string|max:100',
            'ruangan' => 'nullable|string|max:100',
            'pangkat' => 'nullable|string|max:50',
            'no_hp' => 'nullable|string|max:50',
            'ket' => 'nullable|string',
        ]);

        if ($request->has('ruangan')) {
            Ruangan::daftarkanJikaBaru($request->input('ruangan'));
        }

        $pegawai->update($request->only([
            'nama_pegawai',
            'nip',
            'nik',
            'jabatan',
            'ruangan',
            'pangkat',
            'no_hp',
            'ket',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Data pegawai / pemakai berhasil diperbarui',
            'data' => $pegawai,
        ]);
    }

    public function destroy($kode)
    {
        $pegawai = Pegawai::where('kode_pegawai', $kode)->first();

        if (! $pegawai) {
            return response()->json([
                'success' => false,
                'message' => 'Data pegawai tidak ditemukan',
            ], 404);
        }

        $pegawai->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data pegawai berhasil dihapus',
        ]);
    }
}
