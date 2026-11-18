<?php

namespace App\Http\Requests;

class StoreUserRequest extends UserRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $shared = $this->sharedRules();

        return [
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', ...$shared['role']],
            'modul_akses' => $shared['modul_akses'],
            'modul_akses.*' => $shared['modul_akses.*'],
        ];
    }
}
