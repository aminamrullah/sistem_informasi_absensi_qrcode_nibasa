<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LokasiKantor extends Model
{
    use HasFactory;

    protected $table = 'tb_lokasi_kantor';

    protected $fillable = [
        'nama_lokasi',
        'qr_token',
        'latitude',
        'longitude',
        'radius_meter',
        'is_active',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'radius_meter' => 'integer',
        'is_active' => 'boolean',
    ];

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'lokasi_kantor_id');
    }

    public static function lokasiUtama(): ?self
    {
        return self::where('is_active', true)->first();
    }
}
