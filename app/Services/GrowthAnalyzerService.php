<?php

namespace App\Services;

use App\Models\Anak;
use Carbon\Carbon;

class GrowthAnalyzerService
{
    /**
     * Estimasi status gizi sederhana berdasarkan usia bulan dan berat badan anak.
     */
    public function estimasiStatusGizi(int $usiaBulan, float $beratKg, float $tinggiCm): string
    {
        $idealMinKg = 3.0 + ($usiaBulan * 0.22);
        $idealMaxKg = 4.5 + ($usiaBulan * 0.35);

        if ($usiaBulan >= 12 && $tinggiCm < (68 + ($usiaBulan - 12) * 0.45)) {
            return 'risiko_stunting';
        }

        if ($beratKg < $idealMinKg) {
            return 'gizi_kurang';
        }

        if ($beratKg > $idealMaxKg) {
            return 'gizi_lebih';
        }

        return 'gizi_baik';
    }

    public function hitungUsiaBulan(Anak $anak, Carbon $tanggalUkur): int
    {
        return max(1, (int) $anak->tanggal_lahir->diffInMonths($tanggalUkur));
    }
}
