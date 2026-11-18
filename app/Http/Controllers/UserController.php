<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->query('role'));
        }

        $users = $query->get()->map(function ($u) {
            return [
                'id_user' => $u->id_user,
                'nama' => $u->nama,
                'email' => $u->email,
                'role' => $u->role,
                'modul_akses' => is_array($u->modul_akses) 
                    ? $u->modul_akses 
                    : ($u->modul_akses ? json_decode($u->modul_akses, true) : null),
                'dibuat_pada' => $u->dibuat_pada ?? now()->toIso8601String(),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $users,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:Super Admin,Admin,Petugas',
            'modul_akses' => 'nullable',
        ]);

        $idUser = 'USR-' . strtoupper(Str::ulid());

        $modulAkses = $request->modul_akses;
        if (is_string($modulAkses)) {
            $decoded = json_decode($modulAkses, true);
            if (is_array($decoded)) {
                $modulAkses = $decoded;
            }
        }

        $user = User::create([
            'id_user' => $idUser,
            'nama' => $request->nama,
            'email' => strtolower(trim($request->email)),
            'password' => $request->password,
            'role' => $request->role,
            'modul_akses' => $modulAkses,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Akun berhasil dibuat',
            'data' => [
                'id_user' => $user->id_user,
                'nama' => $user->nama,
                'email' => $user->email,
                'role' => $user->role,
                'modul_akses' => $user->modul_akses,
            ],
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $user = User::where('id_user', $id)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan',
            ], 404);
        }

        $request->validate([
            'nama' => 'sometimes|required|string|max:100',
            'email' => 'sometimes|required|email|max:100|unique:users,email,' . $id . ',id_user',
            'password' => 'nullable|string|min:6',
            'role' => 'sometimes|required|in:Super Admin,Admin,Petugas',
            'modul_akses' => 'nullable',
        ]);

        if ($request->filled('nama')) {
            $user->nama = $request->nama;
        }
        if ($request->filled('email')) {
            $user->email = strtolower(trim($request->email));
        }
        if ($request->filled('password')) {
            $user->password = $request->password;
        }
        if ($request->filled('role')) {
            $user->role = $request->role;
        }
        if ($request->has('modul_akses')) {
            $modulAkses = $request->modul_akses;
            if (is_string($modulAkses)) {
                $decoded = json_decode($modulAkses, true);
                if (is_array($decoded)) {
                    $modulAkses = $decoded;
                }
            }
            $user->modul_akses = $modulAkses;
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Akun berhasil diperbarui',
            'data' => [
                'id_user' => $user->id_user,
                'nama' => $user->nama,
                'email' => $user->email,
                'role' => $user->role,
                'modul_akses' => $user->modul_akses,
            ],
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $user = User::where('id_user', $id)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan',
            ], 404);
        }

        if ($user->id_user === $request->user()->id_user) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat menghapus akun sendiri',
            ], 403);
        }

        if ($user->email === 'admin@inventaris.com') {
            return response()->json([
                'success' => false,
                'message' => 'Akun Administrator Utama tidak boleh dihapus',
            ], 403);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Akun berhasil dihapus',
        ]);
    }
}
