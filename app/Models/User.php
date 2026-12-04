<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'tb_user';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function karyawan()
    {
        return $this->hasOne(Karyawan::class, 'user_id');
    }

    public function orangTua()
    {
        return $this->hasOne(OrangTua::class, 'user_id');
    }

    public function apiTokens()
    {
        return $this->hasMany(ApiToken::class, 'user_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPimpinan(): bool
    {
        return $this->role === 'pimpinan';
    }

    public function isKaryawan(): bool
    {
        return in_array($this->role, ['karyawan', 'guru']);
    }

    public function isOrangTua(): bool
    {
        return $this->role === 'orang_tua';
    }

    public function isPengasuh(): bool
    {
        return in_array($this->role, ['admin', 'pimpinan', 'guru', 'karyawan']);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->karyawan?->foto_url ?? $this->orangTua?->foto_url;
    }
}
