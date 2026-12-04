<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Izin;
use Illuminate\Http\Request;

class IzinController extends Controller
{
    public function index(Request $request)
    {
        $izin = Izin::with('karyawan')
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.izin.index', compact('izin'));
    }

    public function approve(Izin $izin)
    {
        $izin->update([
            'status' => 'disetujui',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', "Izin {$izin->karyawan->nama_lengkap} telah disetujui.");
    }

    public function reject(Request $request, Izin $izin)
    {
        $izin->update([
            'status' => 'ditolak',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', "Izin {$izin->karyawan->nama_lengkap} telah ditolak.");
    }
}
