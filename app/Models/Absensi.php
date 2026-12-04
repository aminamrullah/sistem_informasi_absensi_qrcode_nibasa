<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'tb_absensi';

    protected $fillable = [
        'karyawan_id',
        'shift_id',
        'lokasi_kantor_id',
        'tanggal',
        'waktu_masuk',
        'waktu_keluar',
        'status',
        'terlambat_menit',
        'pulang_awal_menit',
        'durasi_kerja_menit',
        'lat_masuk',
        'long_masuk',
        'lat_keluar',
        'long_keluar',
        'jarak_masuk_meter',
        'jarak_keluar_meter',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'waktu_masuk' => 'datetime',
        'waktu_keluar' => 'datetime',
        'terlambat_menit' => 'integer',
        'pulang_awal_menit' => 'integer',
        'durasi_kerja_menit' => 'integer',
        'lat_masuk' => 'float',
        'long_masuk' => 'float',
        'lat_keluar' => 'float',
        'long_keluar' => 'float',
        'jarak_masuk_meter' => 'integer',
        'jarak_keluar_meter' => 'integer',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id');
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }

    public function lokasiKantor()
    {
        return $this->belongsTo(LokasiKantor::class, 'lokasi_kantor_id');
    }

    /**
     * Hitung durasi kerja dalam menit saat keluar
     */
    public function hitungDurasi(): int
    {
        if ($this->waktu_masuk && $this->waktu_keluar) {
            return (int) $this->waktu_masuk->diffInMinutes($this->waktu_keluar);
        }

        return 0;
    }

    /**
     * Cek apakah karyawan terlambat berdasarkan shift
     */
    public function isTerlambat(): bool
    {
        if (! $this->shift || ! $this->waktu_masuk) {
            return false;
        }

        $jamMasukShift = Carbon::parse($this->tanggal->format('Y-m-d').' '.$this->shift->jam_masuk);
        $toleransi = $this->shift->toleransi_terlambat_menit ?? 15;
        $batasWaktu = $jamMasukShift->copy()->addMinutes($toleransi);

        return $this->waktu_masuk->gt($batasWaktu);
    }

    /**
     * Hitung keterlambatan dalam satuan menit
     */
    public function hitungKeterlambatanMenit(): int
    {
        if (! $this->shift || ! $this->waktu_masuk) {
            return 0;
        }

        $jamMasukShift = Carbon::parse($this->tanggal->format('Y-m-d').' '.$this->shift->jam_masuk);
        $toleransi = $this->shift->toleransi_terlambat_menit ?? 15;
        $batasWaktu = $jamMasukShift->copy()->addMinutes($toleransi);

        if ($this->waktu_masuk->gt($batasWaktu)) {
            return (int) $jamMasukShift->diffInMinutes($this->waktu_masuk);
        }

        return 0;
    }
}
