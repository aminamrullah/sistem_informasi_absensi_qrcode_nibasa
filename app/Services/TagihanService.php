<?php

namespace App\Services;

use App\Models\Anak;
use App\Models\Tagihan;
use Carbon\Carbon;

class TagihanService
{
    public const TARIF_PAKET = [
        'fullday' => 1500000,
        'reguler' => 1250000,
        'halfday' => 1200000,
    ];

    /**
     * Hitung nominal SPP bulanan sesuai rincian biaya resmi nibasa.id
     * berdasarkan paket layanan dan usia anak dalam bulan.
     */
    public function nominalPaket(string $paket, int $usiaBulan = 24): int
    {
        if ($paket === 'fullday') {
            if ($usiaBulan <= 12) {
                return 2000000; // 3 bulan - 1 tahun
            }
            if ($usiaBulan >= 72) {
                return 1200000; // 6 - 7 tahun
            }

            return 1500000; // 2 - 6 tahun
        }

        if ($paket === 'halfday') {
            if ($usiaBulan >= 48) {
                return 900000; // 4 - 7 tahun
            }

            return 1200000; // 3 bulan - 4 tahun
        }

        return self::TARIF_PAKET[$paket] ?? self::TARIF_PAKET['fullday'];
    }

    /**
     * Generate tagihan bulanan untuk seluruh anak aktif pada bulan & tahun tertentu.
     */
    public function generateTagihanBulanan(int $bulan, int $tahun, int $biayaTambahan = 0): int
    {
        $anakAktif = Anak::where('status', 'aktif')->get();
        $jatuhTempo = Carbon::createFromDate($tahun, $bulan, 10);
        $created = 0;

        foreach ($anakAktif as $anak) {
            $sudahAda = Tagihan::where('anak_id', $anak->id)
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->exists();

            if ($sudahAda) {
                continue;
            }

            $nominal = $this->nominalPaket($anak->paket_layanan, $anak->usiaBulan());
            $total = $nominal + $biayaTambahan;
            $kode = sprintf('INV-%04d%02d-%04d', $tahun, $bulan, $anak->id);

            Tagihan::create([
                'kode_tagihan' => $kode,
                'anak_id' => $anak->id,
                'orang_tua_id' => $anak->orang_tua_id,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'paket_layanan' => $anak->paket_layanan,
                'nominal' => $nominal,
                'biaya_tambahan' => $biayaTambahan,
                'total_tagihan' => $total,
                'tanggal_jatuh_tempo' => $jatuhTempo,
                'status' => 'belum_lunas',
            ]);

            $created++;
        }

        return $created;
    }
}
