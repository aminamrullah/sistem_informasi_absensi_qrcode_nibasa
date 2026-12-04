<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\KinerjaService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KinerjaController extends Controller
{
    public function __construct(
        protected KinerjaService $kinerjaService
    ) {}

    public function index(Request $request)
    {
        $bulan = (int) ($request->bulan ?? now()->month);
        $tahun = (int) ($request->tahun ?? now()->year);

        $leaderboard = $this->kinerjaService->getLeaderboard($bulan, $tahun);

        return view('admin.kinerja.index', [
            'bulan' => $bulan,
            'tahun' => $tahun,
            'semua' => $leaderboard['semua'],
            'karyawanTerbaik' => $leaderboard['karyawan_terbaik'],
            'karyawanTerburuk' => $leaderboard['karyawan_terburuk'],
        ]);
    }

    public function kalkulasi(Request $request)
    {
        $bulan = (int) ($request->bulan ?? now()->month);
        $tahun = (int) ($request->tahun ?? now()->year);

        $this->kinerjaService->kalkulasiKinerjaBulanan($bulan, $tahun);

        return back()->with('success', "Kinerja kedisiplinan periode {$bulan}/{$tahun} berhasil dihitung ulang.");
    }

    public function exportPdf(Request $request)
    {
        $bulan = (int) ($request->bulan ?? now()->month);
        $tahun = (int) ($request->tahun ?? now()->year);

        $leaderboard = $this->kinerjaService->getLeaderboard($bulan, $tahun);

        $pdf = Pdf::loadView('admin.kinerja.pdf', [
            'bulan' => $bulan,
            'tahun' => $tahun,
            'semua' => $leaderboard['semua'],
            'karyawanTerbaik' => $leaderboard['karyawan_terbaik'],
            'karyawanTerburuk' => $leaderboard['karyawan_terburuk'],
        ])->setPaper('a4', 'landscape');

        return $pdf->download("Laporan_Kinerja_Kedisiplinan_Nibasa_{$bulan}_{$tahun}.pdf");
    }
}
