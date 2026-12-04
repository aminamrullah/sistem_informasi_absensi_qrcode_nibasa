<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'tb_pendaftaran';

    protected $fillable = [
        'kode_pendaftaran',
        'nama_orang_tua',
        'email_orang_tua',
        'no_hp_orang_tua',
        'alamat',
        'domisili_kecamatan',
        'hubungan',
        'nama_anak',
        'jenis_kelamin',
        'tanggal_lahir_anak',
        'paket_layanan',
        'alergi_catatan_medis',
        'catatan_tambahan',
        'consent_privasi_uupdp',
        'consent_foto_publikasi',
        'consent_ip',
        'consent_at',
        'status',
        'diverifikasi_oleh',
        'anak_id',
        'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir_anak' => 'date',
            'consent_privasi_uupdp' => 'boolean',
            'consent_foto_publikasi' => 'boolean',
            'consent_at' => 'datetime',
        ];
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function anak(): BelongsTo
    {
        return $this->belongsTo(Anak::class, 'anak_id');
    }
}
