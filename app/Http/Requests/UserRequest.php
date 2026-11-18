<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Aturan bersama untuk tambah & ubah akun.
 */
abstract class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Hak akses sudah dibatasi middleware role:Super Admin di routes/api.php
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];

        if ($this->filled('email')) {
            $data['email'] = strtolower(trim((string) $this->input('email')));
        }

        // Dukung modul_akses yang dikirim sebagai string JSON
        $modulAkses = $this->input('modul_akses');
        if (is_string($modulAkses)) {
            $decoded = json_decode($modulAkses, true);
            $data['modul_akses'] = is_array($decoded) ? $decoded : null;
        }

        $this->merge($data);
    }

    /**
     * @return array<string, mixed>
     */
    protected function sharedRules(): array
    {
        return [
            'role' => [Rule::in(User::ROLES)],
            'modul_akses' => ['nullable', 'array'],
            'modul_akses.*' => ['string', Rule::in(User::MODULES)],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia (ditampilkan langsung di form).
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama maksimal :max karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal :max karakter.',
            'email.unique' => 'Email sudah dipakai oleh akun lain.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal :min karakter.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role tidak valid.',
            'modul_akses.array' => 'Format modul akses tidak valid.',
            'modul_akses.*.in' => 'Modul akses ":input" tidak dikenal.',
        ];
    }
}
