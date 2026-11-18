<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateUserRequest extends UserRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $shared = $this->sharedRules();

        return [
            'nama' => ['sometimes', 'required', 'string', 'max:100'],
            'email' => [
                'sometimes', 'required', 'email', 'max:100',
                Rule::unique('users', 'email')->ignore($this->route('id'), 'id_user'),
            ],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['sometimes', 'required', ...$shared['role']],
            'modul_akses' => $shared['modul_akses'],
            'modul_akses.*' => $shared['modul_akses.*'],
        ];
    }
}
