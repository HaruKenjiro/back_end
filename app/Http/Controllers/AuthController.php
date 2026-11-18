<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', strtolower(trim($request->email)))->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah',
            ], 401);
        }

        $stored = (string) $user->password;
        if (preg_match('/^\$2[aby]\$/', $stored)) {
            // Akun lama yang masih berupa hash bcrypt
            try {
                $passwordMatches = Hash::check($request->password, $stored);
            } catch (\RuntimeException $e) {
                $passwordMatches = false;
            }
        } else {
            // Password disimpan terbaca (plaintext) di database
            $passwordMatches = hash_equals($stored, (string) $request->password);
        }

        if (!$passwordMatches) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah',
            ], 401);
        }

        $token = $user->createToken('inventaris_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data' => [
                'token' => $token,
                'user' => [
                    'id_user' => $user->id_user,
                    'nama' => $user->nama,
                    'email' => $user->email,
                    'role' => $user->role,
                    'modul_akses' => is_array($user->modul_akses) 
                        ? $user->modul_akses 
                        : ($user->modul_akses ? json_decode($user->modul_akses, true) : null),
                ],
            ],
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated',
            ], 401);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id_user' => $user->id_user,
                'nama' => $user->nama,
                'email' => $user->email,
                'role' => $user->role,
                'modul_akses' => is_array($user->modul_akses) 
                    ? $user->modul_akses 
                    : ($user->modul_akses ? json_decode($user->modul_akses, true) : null),
            ],
        ]);
    }

    public function logout(Request $request)
    {
        // Hapus hanya token yang sedang dipakai (bukan semua perangkat)
        $request->user()?->currentAccessToken()?->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil',
        ]);
    }
}
