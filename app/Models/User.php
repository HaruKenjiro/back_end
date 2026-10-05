<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'nama',
        'email',
        'password',
        'role',
        'modul_akses',
    ];

    protected $casts = [
        'modul_akses' => 'array',
    ];

    public function getAuthPassword()
    {
        return $this->password;
    }
}
