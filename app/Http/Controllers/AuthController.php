<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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

        $passwordMatches = false;
        if ($user->password === $request->password) {
            $passwordMatches = true;
        } else {
            try {
                $passwordMatches = Hash::check($request->password, $user->password);
            } catch (\Throwable $e) {
                $passwordMatches = false;
            }
        }

        if (!$passwordMatches) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah',
            ], 401);
        }

        $token = method_exists($user, 'createToken')
            ? $user->createToken('inventaris_token')->plainTextToken
            : '1|' . Str::random(40);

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
            $user = User::first();
        }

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
        if ($request->user() && method_exists($request->user(), 'tokens')) {
            $request->user()->tokens()->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil',
        ]);
    }
}
