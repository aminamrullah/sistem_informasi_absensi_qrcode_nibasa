<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class OrangTua extends Model
{
    use HasFactory;

    protected $table = 'tb_orang_tua';

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nik_ktp',
        'no_hp',
        'alamat',
        'domisili_kecamatan',
        'pekerjaan',
        'hubungan',
        'foto',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function anak(): HasMany
    {
        return $this->hasMany(Anak::class, 'orang_tua_id');
    }

    public function tagihan(): HasMany
    {
        return $this->hasMany(Tagihan::class, 'orang_tua_id');
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (! $this->foto) {
            return null;
        }

        if (str_starts_with($this->foto, 'http')) {
            return $this->foto;
        }

        return Storage::disk('public')->exists($this->foto) ? asset('storage/'.$this->foto) : null;
    }
}
