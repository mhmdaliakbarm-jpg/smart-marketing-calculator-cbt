<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Kolom "email" dipakai untuk email ATAU nomor WhatsApp / ID login.
    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    public const ROLES = ['admin', 'user'];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Relasi: satu pengguna punya banyak perhitungan
    public function calculations()
    {
        return $this->hasMany(Calculation::class);
    }
}
