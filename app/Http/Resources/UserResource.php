<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Format data user yang dikirim ke frontend. Password tidak pernah ikut dikirim.
 *
 * @mixin User
 */
class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id_user' => $this->id_user,
            'nama' => $this->nama,
            'email' => $this->email,
            'role' => $this->role,
            'modul_akses' => $this->modul_akses,
            'dibuat_pada' => $this->dibuat_pada,
        ];
    }
}
