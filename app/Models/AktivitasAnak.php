<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class AktivitasAnak extends Model
{
    use HasFactory;

    protected $table = 'tb_aktivitas_anak';

    protected $fillable = [
        'anak_id',
        'pengasuh_id',
        'tanggal',
        'waktu',
        'kategori',
        'judul',
        'deskripsi',
        'mood',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function anak(): BelongsTo
    {
        return $this->belongsTo(Anak::class, 'anak_id');
    }

    public function pengasuh(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'pengasuh_id');
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (! $this->foto) {
            return null;
        }

        return Storage::disk('public')->exists($this->foto) ? asset('storage/'.$this->foto) : null;
    }
}
