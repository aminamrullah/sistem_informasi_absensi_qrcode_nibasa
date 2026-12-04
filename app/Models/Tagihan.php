<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tagihan extends Model
{
    use HasFactory;

    protected $table = 'tb_tagihan';

    protected $fillable = [
        'kode_tagihan',
        'anak_id',
        'orang_tua_id',
        'bulan',
        'tahun',
        'paket_layanan',
        'nominal',
        'biaya_tambahan',
        'total_tagihan',
        'tanggal_jatuh_tempo',
        'status',
        'metode_pembayaran',
        'bukti_bayar',
        'tanggal_bayar',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'bulan' => 'integer',
            'tahun' => 'integer',
            'nominal' => 'integer',
            'biaya_tambahan' => 'integer',
            'total_tagihan' => 'integer',
            'tanggal_jatuh_tempo' => 'date',
            'tanggal_bayar' => 'datetime',
        ];
    }

    public function anak(): BelongsTo
    {
        return $this->belongsTo(Anak::class, 'anak_id');
    }

    public function orangTua(): BelongsTo
    {
        return $this->belongsTo(OrangTua::class, 'orang_tua_id');
    }
}
