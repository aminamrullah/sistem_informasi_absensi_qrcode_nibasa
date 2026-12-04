<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Anak extends Model
{
    use HasFactory;

    protected $table = 'tb_anak';

    protected $fillable = [
        'orang_tua_id',
        'pengasuh_id',
        'kode_anak',
        'qr_token',
        'nama_lengkap',
        'nama_panggilan',
        'jenis_kelamin',
        'tanggal_lahir',
        'kelompok_usia',
        'paket_layanan',
        'alergi_catatan_medis',
        'domisili_kecamatan',
        'foto',
        'consent_foto_web',
        'consent_data_medis',
        'consent_signed_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'consent_foto_web' => 'boolean',
            'consent_data_medis' => 'boolean',
            'consent_signed_at' => 'datetime',
        ];
    }

    public function orangTua(): BelongsTo
    {
        return $this->belongsTo(OrangTua::class, 'orang_tua_id');
    }

    public function pengasuh(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'pengasuh_id');
    }

    public function presensiAnak(): HasMany
    {
        return $this->hasMany(PresensiAnak::class, 'anak_id');
    }

    public function aktivitasAnak(): HasMany
    {
        return $this->hasMany(AktivitasAnak::class, 'anak_id');
    }

    public function tumbuhKembang(): HasMany
    {
        return $this->hasMany(TumbuhKembang::class, 'anak_id');
    }

    public function tagihan(): HasMany
    {
        return $this->hasMany(Tagihan::class, 'anak_id');
    }

    public function usiaBulan(?Carbon $padaTanggal = null): int
    {
        if (! $this->tanggal_lahir) {
            return 0;
        }

        return (int) $this->tanggal_lahir->diffInMonths($padaTanggal ?? now());
    }

    public function labelUsia(): string
    {
        $bulan = $this->usiaBulan();
        $tahun = intdiv($bulan, 12);
        $sisaBulan = $bulan % 12;

        if ($tahun === 0) {
            return "{$sisaBulan} bln";
        }

        return $sisaBulan > 0 ? "{$tahun} thn {$sisaBulan} bln" : "{$tahun} thn";
    }

    public static function tentukanKelompokUsia(Carbon $tanggalLahir): string
    {
        $bulan = (int) $tanggalLahir->diffInMonths(now());

        if ($bulan < 12) {
            return 'bayi';
        }
        if ($bulan < 36) {
            return 'toddler';
        }
        if ($bulan < 48) {
            return 'playgroup';
        }

        return 'tk';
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

    protected static function booted(): void
    {
        static::creating(function (Anak $anak): void {
            if (empty($anak->qr_token)) {
                $anak->qr_token = 'NBS-ANAK-'.strtoupper(Str::random(12));
            }
        });
    }

    public function ensureQrToken(): string
    {
        if (empty($this->qr_token)) {
            $this->update([
                'qr_token' => 'NBS-ANAK-'.strtoupper(Str::random(12)),
            ]);
        }

        return $this->qr_token;
    }
}
