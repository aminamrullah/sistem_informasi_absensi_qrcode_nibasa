<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lembur extends Model
{
    use HasFactory;

    protected $table = 'tb_lembur';

    protected $fillable = [
        'karyawan_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'durasi_menit',
        'alasan_lembur',
        'status_persetujuan',
        'disetujui_oleh',
        'waktu_disetujui',
        'catatan_admin',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'durasi_menit' => 'integer',
        'waktu_disetujui' => 'datetime',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id');
    }

    public function disetujuiOleh()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    public function isPending(): bool
    {
        return $this->status_persetujuan === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status_persetujuan === 'approved';
    }
}
