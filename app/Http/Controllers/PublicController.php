<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use App\Models\Karyawan;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $jumlahAnakAktif = Anak::where('status', 'aktif')->count();
        $jumlahPengasuh = Karyawan::whereIn('jabatan', ['guru', 'karyawan'])->where('status', 'aktif')->count();

        return view('public.home', compact('jumlahAnakAktif', 'jumlahPengasuh'));
    }

    public function privacyPolicy(): View
    {
        return view('public.privacy-policy');
    }

    public function terms(): View
    {
        return view('public.terms');
    }
}
