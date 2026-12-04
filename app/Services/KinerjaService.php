<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\Izin;
use App\Models\Karyawan;
use App\Models\Lembur;
use App\Models\PenilaianKinerja;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class KinerjaService
{
    /**
     * Kalkulasi seluruh kinerja kedisiplinan karyawan untuk suatu periode bulan dan tahun.
     */
    public function kalkulasiKinerjaBulanan(int $bulan, int $tahun): Collection
    {
        $karyawans = Karyawan::where('status', 'aktif')->get();

        // Hitung total hari kerja (Senin - Jumat) dalam bulan tersebut
        $awalBulan = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
        $akhirBulan = $awalBulan->copy()->endOfMonth();

        $totalHariKerja = 0;
        $curr = $awalBulan->copy();
        while ($curr->lte($akhirBulan)) {
            if (! $curr->isWeekend()) {
                $totalHariKerja++;
            }
            $curr->addDay();
        }

        if ($totalHariKerja === 0) {
            $totalHariKerja = 20;
        }

        $records = [];

        foreach ($karyawans as $karyawan) {
            // 1. Data Kehadiran
            $absensiList = Absensi::where('karyawan_id', $karyawan->id)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->get();

            $totalHadir = $absensiList->count();
            $terlambatList = $absensiList->where('status', 'terlambat');
            $totalTerlambatFrekuensi = $terlambatList->count();
            $totalTerlambatMenit = $absensiList->sum('terlambat_menit');
            $pulangAwalFrekuensi = $absensiList->where('pulang_awal_menit', '>', 0)->count();

            // 2. Data Izin / Cuti
            $totalIzinCuti = Izin::where('karyawan_id', $karyawan->id)
                ->where('status', 'disetujui')
                ->where(function ($q) use ($awalBulan, $akhirBulan) {
                    $q->whereBetween('tanggal_mulai', [$awalBulan, $akhirBulan])
                        ->orWhereBetween('tanggal_selesai', [$awalBulan, $akhirBulan]);
                })
                ->get()
                ->sum(fn ($i) => $i->durasiHari());

            // 3. Data Lembur yang disetujui
            $totalLemburMenit = Lembur::where('karyawan_id', $karyawan->id)
                ->where('status_persetujuan', 'approved')
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->sum('durasi_menit');

            // 4. Hitung Alpa (Hari kerja efektif yang tidak ada presensi dan tidak ada izin)
            $totalHariAbsenAtauIzin = $totalHadir + $totalIzinCuti;
            $totalAlpa = max(0, $totalHariKerja - $totalHariAbsenAtauIzin);

            // 5. Formula Skor Kedisiplinan (0 - 100)
            $persentaseKehadiran = $totalHariKerja > 0 ? round(($totalHadir / $totalHariKerja) * 100, 2) : 0;

            $skorKehadiran = $persentaseKehadiran;

            // Pinalti keterlambatan:
            // Telat <= 15m: 1.5 poin; Telat > 15m: 3 poin; + 0.1 poin per 10 menit
            $pinaltiTelat = 0;
            foreach ($terlambatList as $item) {
                $pinaltiTelat += ($item->terlambat_menit <= 15) ? 1.5 : 3.0;
            }
            $pinaltiTelat += round(($totalTerlambatMenit / 10) * 0.1, 2);

            $pinaltiPulangAwal = $pulangAwalFrekuensi * 2.0;
            $pinaltiAlpa = $totalAlpa * 15.0;

            // Bonus lembur: +1 poin per 60 menit (maksimal +10 poin)
            $bonusLembur = min(10.0, round(($totalLemburMenit / 60) * 1.0, 2));

            $skorKedisiplinan = round(max(0, min(100, $skorKehadiran - $pinaltiTelat - $pinaltiPulangAwal - $pinaltiAlpa + $bonusLembur)), 2);

            // Tentukan predikat
            $predikat = match (true) {
                $skorKedisiplinan >= 95.0 => 'Sangat Baik',
                $skorKedisiplinan >= 85.0 => 'Baik',
                $skorKedisiplinan >= 75.0 => 'Cukup',
                $skorKedisiplinan >= 60.0 => 'Kurang',
                default => 'Buruk',
            };

            $records[] = [
                'karyawan_id' => $karyawan->id,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'total_hari_kerja' => $totalHariKerja,
                'total_hadir' => $totalHadir,
                'total_terlambat_frekuensi' => $totalTerlambatFrekuensi,
                'total_terlambat_menit' => $totalTerlambatMenit,
                'total_lembur_menit' => $totalLemburMenit,
                'total_izin_cuti' => $totalIzinCuti,
                'total_alpa' => $totalAlpa,
                'persentase_kehadiran' => $persentaseKehadiran,
                'skor_kedisiplinan' => $skorKedisiplinan,
                'predikat' => $predikat,
            ];
        }

        // Urutkan untuk menentukan ranking
        usort($records, function ($a, $b) {
            if ($b['skor_kedisiplinan'] != $a['skor_kedisiplinan']) {
                return $b['skor_kedisiplinan'] <=> $a['skor_kedisiplinan'];
            }
            if ($b['persentase_kehadiran'] != $a['persentase_kehadiran']) {
                return $b['persentase_kehadiran'] <=> $a['persentase_kehadiran'];
            }

            return $a['total_terlambat_menit'] <=> $b['total_terlambat_menit'];
        });

        // Simpan ke database dengan peringkat
        foreach ($records as $index => $data) {
            $data['peringkat'] = $index + 1;

            PenilaianKinerja::updateOrCreate(
                [
                    'karyawan_id' => $data['karyawan_id'],
                    'bulan' => $data['bulan'],
                    'tahun' => $data['tahun'],
                ],
                $data
            );
        }

        return PenilaianKinerja::with('karyawan.user')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->orderBy('peringkat', 'asc')
            ->get();
    }

    /**
     * Dapatkan data leaderboard Karyawan Terbaik dan Karyawan Terburuk
     */
    public function getLeaderboard(int $bulan, int $tahun): array
    {
        $penilaian = PenilaianKinerja::with('karyawan.user')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->orderBy('peringkat', 'asc')
            ->get();

        if ($penilaian->isEmpty()) {
            $penilaian = $this->kalkulasiKinerjaBulanan($bulan, $tahun);
        }

        $karyawanTerbaik = $penilaian->take(5);
        $karyawanTerburuk = $penilaian->sortByDesc('peringkat')->take(5)->values();

        return [
            'semua' => $penilaian,
            'karyawan_terbaik' => $karyawanTerbaik,
            'karyawan_terburuk' => $karyawanTerburuk,
        ];
    }
}
