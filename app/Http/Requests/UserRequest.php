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
}
