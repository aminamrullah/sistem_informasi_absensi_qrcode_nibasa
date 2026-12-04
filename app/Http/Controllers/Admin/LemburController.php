<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lembur;
use App\Services\LemburService;
use Illuminate\Http\Request;

class LemburController extends Controller
{
    public function __construct(
        protected LemburService $lemburService
    ) {}

    public function index(Request $request)
    {
        $query = Lembur::with(['karyawan.user', 'disetujuiOleh'])
            ->when($request->status, fn ($q) => $q->where('status_persetujuan', $request->status))
            ->when($request->bulan, fn ($q) => $q->whereMonth('tanggal', $request->bulan))
            ->when($request->tahun, fn ($q) => $q->whereYear('tanggal', $request->tahun));

        $lemburList = $query->latest('tanggal')->paginate(15)->withQueryString();

        return view('admin.lembur.index', compact('lemburList'));
    }

    public function approve(Request $request, Lembur $lembur)
    {
        $this->lemburService->setujuiLembur($lembur, auth()->user(), $request->input('catatan_admin'));

        return back()->with('success', "Pengajuan lembur {$lembur->karyawan->nama_lengkap} berhasil disetujui.");
    }

    public function reject(Request $request, Lembur $lembur)
    {
        $this->lemburService->tolakLembur($lembur, auth()->user(), $request->input('catatan_admin'));

        return back()->with('success', "Pengajuan lembur {$lembur->karyawan->nama_lengkap} ditolak.");
    }
}
