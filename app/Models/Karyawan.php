<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'tb_karyawan';

    protected $fillable = [
        'user_id',
        'nik',
        'nama_lengkap',
        'jabatan',
        'divisi',
        'no_hp',
        'foto',
        'qr_token',
        'tanggal_bergabung',
        'kuota_cuti_tahunan',
        'status',
    ];

    protected $casts = [
        'tanggal_bergabung' => 'date',
        'kuota_cuti_tahunan' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        // Auto-generate QR token unik saat karyawan baru dibuat
        static::creating(function ($karyawan) {
            if (empty($karyawan->qr_token)) {
                $karyawan->qr_token = Str::uuid()->toString();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'karyawan_id');
    }

    public function izin()
    {
        return $this->hasMany(Izin::class, 'karyawan_id');
    }

    public function lembur()
    {
        return $this->hasMany(Lembur::class, 'karyawan_id');
    }

    public function penilaianKinerja()
    {
        return $this->hasMany(PenilaianKinerja::class, 'karyawan_id');
    }

    public function absensiHariIni()
    {
        return $this->hasOne(Absensi::class, 'karyawan_id')
            ->whereDate('tanggal', today());
    }

    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }

    public function getFotoUrlAttribute(): ?string
    {
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            return asset('storage/'.$this->foto);
        }

        return null;
    }
}
