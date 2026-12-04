<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\LokasiKantor;
use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;

class AbsensiService
{
    public function __construct(
        protected GeofenceService $geofenceService
    ) {}

    /**
     * Proses scan QR dari tablet kantor (Kiosk) — men-scan token milik karyawan
     */
    public function prosesAbsensi(string $qrToken, bool $konfirmasiPulang = false): array
    {
        $karyawan = Karyawan::where('qr_token', $qrToken)
            ->where('status', 'aktif')
            ->with('user')
            ->first();

        if (! $karyawan) {
            return [
                'success' => false,
                'message' => 'QR Code tidak dikenali atau karyawan tidak aktif.',
                'type' => 'error',
            ];
        }

        $sekarang = Carbon::now();
        $hari_ini = $sekarang->toDateString();

        $absensi = Absensi::with('shift')
            ->where('karyawan_id', $karyawan->id)
            ->whereDate('tanggal', $hari_ini)
            ->first();

        if (! $absensi) {
            $lokasi = LokasiKantor::lokasiUtama();
            $lat = $lokasi?->latitude ?? 0;
            $long = $lokasi?->longitude ?? 0;

            return $this->catatMasukKaryawan($karyawan, $lokasi ?? new LokasiKantor(['id' => null]), $sekarang, $lat, $long, 0);
        }

        if ($absensi->waktu_masuk && ! $absensi->waktu_keluar) {
            $lokasi = $absensi->lokasiKantor ?? LokasiKantor::lokasiUtama();
            $lat = $lokasi?->latitude ?? 0;
            $long = $lokasi?->longitude ?? 0;

            return $this->catatKeluarKaryawan($absensi, $karyawan, $lokasi ?? new LokasiKantor(['id' => null]), $sekarang, $lat, $long, 0, $konfirmasiPulang);
        }

        $jamMasuk = $absensi->waktu_masuk?->format('H:i') ?? '-';
        $jamKeluar = $absensi->waktu_keluar?->format('H:i') ?? '-';

        return [
            'success' => false,
            'type' => 'warning',
            'message' => "{$karyawan->nama_lengkap} sudah menyelesaikan absensi masuk ({$jamMasuk}) dan keluar ({$jamKeluar}) hari ini.",
            'karyawan' => $karyawan->nama_lengkap,
            'waktu_masuk' => $jamMasuk,
            'waktu_keluar' => $jamKeluar,
        ];
    }

    /**
     * Proses absensi mandiri karyawan yang men-scan QR Code di Meja TU dengan ponselnya.
     */
    public function prosesAbsensiKaryawan(
        User $user,
        string $qrToken,
        ?float $latitude = null,
        ?float $longitude = null,
        bool $konfirmasiPulang = false
    ): array {
        // 1. Cek karyawan aktif yang terikat dengan user login
        $karyawan = $user->karyawan;
        if (! $karyawan || $karyawan->status !== 'aktif') {
            return [
                'success' => false,
                'type' => 'error',
                'message' => 'Data profil karyawan Anda tidak aktif atau belum terdaftar.',
            ];
        }

        // 2. Validasi Token QR Meja TU
        $lokasi = LokasiKantor::where('qr_token', $qrToken)
            ->where('is_active', true)
            ->first();

        if (! $lokasi) {
            return [
                'success' => false,
                'type' => 'error',
                'message' => 'QR Code Meja TU tidak dikenali atau sudah tidak aktif. Pastikan Anda men-scan QR resmi di Meja TU.',
            ];
        }

        // 3. Validasi Geofencing GPS Radius Meja TU
        $jarakMeter = 0;
        if ($latitude !== null && $longitude !== null) {
            $jarakMeter = (int) round($this->geofenceService->hitungJarakMeter(
                $latitude,
                $longitude,
                $lokasi->latitude,
                $lokasi->longitude
            ));

            if ($jarakMeter > $lokasi->radius_meter) {
                return [
                    'success' => false,
                    'type' => 'out_of_radius',
                    'message' => "Anda terdeteksi berjarak {$jarakMeter} meter dari {$lokasi->nama_lokasi} (Batas maksimal: {$lokasi->radius_meter} meter). Silakan dekati meja TU untuk presensi.",
                    'jarak_meter' => $jarakMeter,
                    'radius_meter' => $lokasi->radius_meter,
                ];
            }
        } else {
            return [
                'success' => false,
                'type' => 'gps_required',
                'message' => 'Akses lokasi GPS perangkat Anda tidak terdeteksi. Harap izinkan akses lokasi pada browser HP Anda untuk memvalidasi presensi di meja TU.',
            ];
        }

        $sekarang = Carbon::now();
        $hariIni = $sekarang->toDateString();

        // 4. Cek record absensi hari ini
        $absensi = Absensi::with('shift')
            ->where('karyawan_id', $karyawan->id)
            ->whereDate('tanggal', $hariIni)
            ->first();

        // A. Belum absen masuk -> Catat Masuk
        if (! $absensi) {
            return $this->catatMasukKaryawan($karyawan, $lokasi, $sekarang, $latitude, $longitude, $jarakMeter);
        }

        // B. Sudah masuk tapi belum pulang -> Catat Pulang
        if ($absensi->waktu_masuk && ! $absensi->waktu_keluar) {
            return $this->catatKeluarKaryawan($absensi, $karyawan, $lokasi, $sekarang, $latitude, $longitude, $jarakMeter, $konfirmasiPulang);
        }

        // C. Sudah masuk dan sudah keluar -> Lengkap
        $jamMasuk = $absensi->waktu_masuk?->format('H:i') ?? '-';
        $jamKeluar = $absensi->waktu_keluar?->format('H:i') ?? '-';

        return [
            'success' => false,
            'type' => 'info',
            'message' => "Anda sudah menyelesaikan absensi hari ini (Masuk: {$jamMasuk} WIB, Pulang: {$jamKeluar} WIB).",
            'karyawan' => $karyawan->nama_lengkap,
            'waktu_masuk' => $jamMasuk,
            'waktu_keluar' => $jamKeluar,
        ];
    }

    /**
     * Catat absensi masuk
     */
    protected function catatMasukKaryawan(
        Karyawan $karyawan,
        LokasiKantor $lokasi,
        Carbon $sekarang,
        float $lat,
        float $long,
        int $jarakMeter
    ): array {
        $shift = Shift::shiftAktifSekarang() ?? Shift::where('is_active', true)->first();

        $status = 'hadir';
        $terlambatMenit = 0;

        if ($shift && $shift->jam_masuk) {
            $jamMasukShift = Carbon::parse($sekarang->toDateString().' '.$shift->jam_masuk);
            $toleransi = $shift->toleransi_terlambat_menit ?? 15;
            $batasWaktu = $jamMasukShift->copy()->addMinutes($toleransi);

            if ($sekarang->gt($batasWaktu)) {
                $status = 'terlambat';
                $terlambatMenit = (int) $jamMasukShift->diffInMinutes($sekarang);
            }
        }

        $absensi = Absensi::create([
            'karyawan_id' => $karyawan->id,
            'shift_id' => $shift?->id,
            'lokasi_kantor_id' => $lokasi->id,
            'tanggal' => $sekarang->toDateString(),
            'waktu_masuk' => $sekarang,
            'status' => $status,
            'terlambat_menit' => $terlambatMenit,
            'lat_masuk' => $lat,
            'long_masuk' => $long,
            'jarak_masuk_meter' => $jarakMeter,
        ]);

        $jamStr = $sekarang->format('H:i:s');
        $pesan = $status === 'terlambat'
            ? "Absen masuk berhasil dicatat pukul {$jamStr} WIB. Anda tercatat terlambat {$terlambatMenit} menit."
            : "Selamat datang, {$karyawan->nama_lengkap}! Absen masuk tepat waktu tercatat pukul {$jamStr} WIB.";

        return [
            'success' => true,
            'type' => 'masuk',
            'status_kehadiran' => $status,
            'message' => $pesan,
            'karyawan' => $karyawan->nama_lengkap,
            'waktu' => $sekarang->format('H:i'),
            'shift' => $shift?->nama_shift,
            'terlambat_menit' => $terlambatMenit,
            'jarak_meter' => $jarakMeter,
        ];
    }

    /**
     * Catat absensi pulang
     */
    protected function catatKeluarKaryawan(
        Absensi $absensi,
        Karyawan $karyawan,
        LokasiKantor $lokasi,
        Carbon $sekarang,
        float $lat,
        float $long,
        int $jarakMeter,
        bool $konfirmasiPulang
    ): array {
        $shift = $absensi->shift ?? Shift::shiftAktifSekarang() ?? Shift::where('is_active', true)->first();
        $selisihMenitMasuk = (int) $absensi->waktu_masuk->diffInMinutes($sekarang);

        $sudahMasukJamPulang = false;
        if ($shift && $shift->jam_keluar) {
            $jamKeluarShift = Carbon::parse($absensi->tanggal->format('Y-m-d').' '.$shift->jam_keluar);
            $sudahMasukJamPulang = $sekarang->gte($jamKeluarShift) && $selisihMenitMasuk >= 15;
        } else {
            $sudahMasukJamPulang = $selisihMenitMasuk >= 240;
        }

        // Jika belum jam pulang dan belum konfirmasi, minta konfirmasi pengguna
        if (! $sudahMasukJamPulang && ! $konfirmasiPulang) {
            $jamMasukStr = $absensi->waktu_masuk->format('H:i');
            $jamKeluarStr = $shift ? substr($shift->jam_keluar, 0, 5) : '-';

            return [
                'success' => true,
                'type' => 'konfirmasi_pulang',
                'needs_confirmation' => true,
                'message' => "Anda sudah absen masuk pukul {$jamMasukStr} WIB. Jadwal jam pulang shift adalah {$jamKeluarStr} WIB. Apakah Anda yakin ingin absen pulang sekarang?",
                'karyawan' => $karyawan->nama_lengkap,
                'waktu_masuk' => $jamMasukStr,
                'jam_keluar_shift' => $jamKeluarStr,
                'shift' => $shift?->nama_shift,
            ];
        }

        $durasiMenit = (int) $absensi->waktu_masuk->diffInMinutes($sekarang);
        $pulangAwalMenit = 0;

        if ($shift && $shift->jam_keluar) {
            $jamKeluarShift = Carbon::parse($absensi->tanggal->format('Y-m-d').' '.$shift->jam_keluar);
            if ($sekarang->lt($jamKeluarShift)) {
                $pulangAwalMenit = (int) $sekarang->diffInMinutes($jamKeluarShift);
            }
        }

        $absensi->update([
            'waktu_keluar' => $sekarang,
            'durasi_kerja_menit' => $durasiMenit,
            'pulang_awal_menit' => $pulangAwalMenit,
            'lat_keluar' => $lat,
            'long_keluar' => $long,
            'jarak_keluar_meter' => $jarakMeter,
        ]);

        $jamKerja = intdiv($durasiMenit, 60);
        $menitKerja = $durasiMenit % 60;
        $durasiStr = "{$jamKerja} jam {$menitKerja} menit";

        return [
            'success' => true,
            'type' => 'keluar',
            'message' => "Terima kasih atas kerja keras Anda hari ini, {$karyawan->nama_lengkap}! Absen pulang tercatat pukul {$sekarang->format('H:i')} WIB (Durasi kerja: {$durasiStr}).",
            'karyawan' => $karyawan->nama_lengkap,
            'waktu_masuk' => $absensi->waktu_masuk->format('H:i'),
            'waktu_keluar' => $sekarang->format('H:i'),
            'durasi_kerja' => $durasiStr,
            'jarak_meter' => $jarakMeter,
        ];
    }
}
