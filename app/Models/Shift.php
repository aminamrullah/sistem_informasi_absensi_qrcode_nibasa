<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $table = 'tb_shift';

    protected $fillable = [
        'nama_shift',
        'jam_masuk',
        'jam_keluar',
        'toleransi_terlambat_menit',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'toleransi_terlambat_menit' => 'integer',
    ];

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'shift_id');
    }

    /**
     * Dapatkan shift yang aktif sesuai waktu sekarang
     */
    public static function shiftAktifSekarang(): ?self
    {
        $now = now()->format('H:i:s');

        return self::where('is_active', true)
            ->whereTime('jam_masuk', '<=', $now)
            ->whereTime('jam_keluar', '>=', $now)
            ->first();
    }
}
