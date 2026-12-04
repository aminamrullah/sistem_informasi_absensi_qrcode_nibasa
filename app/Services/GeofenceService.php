<?php

namespace App\Services;

class GeofenceService
{
    /**
     * Hitung jarak antara dua koordinat GPS (lat, long) dalam satuan meter menggunakan Haversine Formula.
     */
    public function hitungJarakMeter(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000; // Radius bumi dalam satuan meter

        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($lonDelta / 2) * sin($lonDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadius * $c, 2);
    }

    /**
     * Cek apakah koordinat user berada di dalam radius toleransi lokasi kantor.
     */
    public function apakahDiDalamRadius(float $latUser, float $lonUser, float $latKantor, float $lonKantor, int $radiusMeter): bool
    {
        $jarak = $this->hitungJarakMeter($latUser, $lonUser, $latKantor, $lonKantor);

        return $jarak <= $radiusMeter;
    }
}
