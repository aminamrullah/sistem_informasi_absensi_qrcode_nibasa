<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresensiAnak extends Model
{
    use HasFactory;

    protected $table = 'tb_presensi_anak';

    protected $fillable = [
        'anak_id',
        'dicatat_oleh',
        'tanggal',
        'jam_datang',
        'jam_jemput',
        'pengantar',
        'penjemput',
        'status',
        'suhu_tubuh',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'suhu_tubuh' => 'float',
        ];
    }

    public function anak(): BelongsTo
    {
        return $this->belongsTo(Anak::class, 'anak_id');
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }
}
