<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenilaianKinerja extends Model
{
    use HasFactory;

    protected $table = 'tb_penilaian_kinerja';

    protected $fillable = [
        'karyawan_id',
        'bulan',
        'tahun',
        'total_hari_kerja',
        'total_hadir',
        'total_terlambat_frekuensi',
        'total_terlambat_menit',
        'total_lembur_menit',
        'total_izin_cuti',
        'total_alpa',
        'persentase_kehadiran',
        'skor_kedisiplinan',
        'predikat',
        'peringkat',
    ];

    protected $casts = [
        'bulan' => 'integer',
        'tahun' => 'integer',
        'total_hari_kerja' => 'integer',
        'total_hadir' => 'integer',
        'total_terlambat_frekuensi' => 'integer',
        'total_terlambat_menit' => 'integer',
        'total_lembur_menit' => 'integer',
        'total_izin_cuti' => 'integer',
        'total_alpa' => 'integer',
        'persentase_kehadiran' => 'float',
        'skor_kedisiplinan' => 'float',
        'peringkat' => 'integer',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id');
    }
}
