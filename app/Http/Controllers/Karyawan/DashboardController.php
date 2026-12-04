<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $karyawan = auth()->user()->karyawan;

        if (! $karyawan) {
            abort(404, 'Data karyawan tidak ditemukan.');
        }

        $absensiHariIni = $karyawan->absensiHariIni()->with('shift')->first();
        $totalHadirBulanIni = Absensi::where('karyawan_id', $karyawan->id)
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->whereIn('status', ['hadir', 'terlambat'])
            ->count();

        $totalTerlambat = Absensi::where('karyawan_id', $karyawan->id)
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->where('status', 'terlambat')
            ->count();

        $totalAlpha = Absensi::where('karyawan_id', $karyawan->id)
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->where('status', 'alpha')
            ->count();

        $absensiTerakhir = Absensi::where('karyawan_id', $karyawan->id)
            ->with('shift')
            ->latest('tanggal')
            ->take(7)
            ->get();

        return view('karyawan.dashboard', compact(
            'karyawan', 'absensiHariIni',
            'totalHadirBulanIni', 'totalTerlambat', 'totalAlpha',
            'absensiTerakhir'
        ));
    }

    public function riwayat(Request $request)
    {
        $karyawan = auth()->user()->karyawan;

        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $absensi = Absensi::where('karyawan_id', $karyawan->id)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->with('shift')
            ->orderBy('tanggal')
            ->paginate(20);

        return view('karyawan.riwayat', compact('karyawan', 'absensi', 'bulan', 'tahun'));
    }
}
