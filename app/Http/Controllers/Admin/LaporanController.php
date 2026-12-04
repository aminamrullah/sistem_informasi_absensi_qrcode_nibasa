<?php

namespace App\Http\Controllers\Admin;

use App\Exports\AbsensiExport;
use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Karyawan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'bulan' => 'nullable|integer|between:1,12',
            'tahun' => 'nullable|integer|between:2020,2099',
            'karyawan_id' => 'nullable|exists:karyawan,id',
        ]);

        $bulan = $request->integer('bulan') ?: now()->month;
        $tahun = $request->integer('tahun') ?: now()->year;
        $karyawanId = $request->karyawan_id;

        $query = Absensi::with(['karyawan', 'shift'])
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->when($karyawanId, fn ($q) => $q->where('karyawan_id', $karyawanId));

        $absensi = $query->orderBy('tanggal')->paginate(30)->withQueryString();
        $karyawan = Karyawan::where('status', 'aktif')->orderBy('nama_lengkap')->get();

        // Statistik ringkasan
        $totalHadir = $query->clone()->where('status', 'hadir')->count();
        $totalTerlambat = $query->clone()->where('status', 'terlambat')->count();
        $totalIzin = $query->clone()->where('status', 'izin')->count();
        $totalAlpha = $query->clone()->where('status', 'alpha')->count();

        return view('admin.laporan.index', compact(
            'absensi', 'karyawan', 'bulan', 'tahun',
            'totalHadir', 'totalTerlambat', 'totalIzin', 'totalAlpha'
        ));
    }

    public function exportPdf(Request $request)
    {
        $request->validate([
            'bulan' => 'nullable|integer|between:1,12',
            'tahun' => 'nullable|integer|between:2020,2099',
            'karyawan_id' => 'nullable|exists:karyawan,id',
        ]);

        $bulan = $request->integer('bulan') ?: now()->month;
        $tahun = $request->integer('tahun') ?: now()->year;

        $absensi = Absensi::with(['karyawan', 'shift'])
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->when($request->karyawan_id, fn ($q) => $q->where('karyawan_id', $request->karyawan_id))
            ->orderBy('tanggal')
            ->get();

        $namaBulan = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y');

        $pdf = Pdf::loadView('admin.laporan.pdf', compact('absensi', 'namaBulan'))
            ->setPaper('a4', 'landscape');

        return $pdf->download("laporan-absensi-{$bulan}-{$tahun}.pdf");
    }

    public function exportExcel(Request $request)
    {
        $request->validate([
            'bulan' => 'nullable|integer|between:1,12',
            'tahun' => 'nullable|integer|between:2020,2099',
            'karyawan_id' => 'nullable|exists:karyawan,id',
        ]);

        $bulan = $request->integer('bulan') ?: now()->month;
        $tahun = $request->integer('tahun') ?: now()->year;

        return Excel::download(
            new AbsensiExport($bulan, $tahun, $request->karyawan_id),
            "laporan-absensi-{$bulan}-{$tahun}.xlsx"
        );
    }
}
