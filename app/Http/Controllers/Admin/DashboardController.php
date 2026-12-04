<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Karyawan;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();

        $totalKaryawan = Karyawan::where('status', 'aktif')->count();
        $totalHadir = Absensi::whereDate('tanggal', $today)
            ->whereIn('status', ['hadir', 'terlambat'])->count();
        $totalTerlambat = Absensi::whereDate('tanggal', $today)
            ->where('status', 'terlambat')->count();
        $totalAlpha = $totalKaryawan - $totalHadir;

        $absensiHariIni = Absensi::with(['karyawan'])
            ->whereDate('tanggal', $today)
            ->latest('waktu_masuk')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalKaryawan',
            'totalHadir',
            'totalTerlambat',
            'totalAlpha',
            'absensiHariIni'
        ));
    }
}
