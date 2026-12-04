<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TumbuhKembang extends Model
{
    use HasFactory;

    protected $table = 'tb_tumbuh_kembang';

    protected $fillable = [
        'anak_id',
        'dicatat_oleh',
        'tanggal_ukur',
        'usia_bulan',
        'berat_badan_kg',
        'tinggi_badan_cm',
        'lingkar_kepala_cm',
        'status_gizi',
        'catatan_perkembangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_ukur' => 'date',
            'usia_bulan' => 'integer',
            'berat_badan_kg' => 'float',
            'tinggi_badan_cm' => 'float',
            'lingkar_kepala_cm' => 'float',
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
