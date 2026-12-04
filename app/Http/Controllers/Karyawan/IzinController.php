<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Izin;
use Illuminate\Http\Request;

class IzinController extends Controller
{
    public function index()
    {
        $karyawan = auth()->user()->karyawan;
        $izin = Izin::where('karyawan_id', $karyawan->id)
            ->latest()
            ->paginate(10);

        return view('karyawan.izin.index', compact('izin'));
    }

    public function create()
    {
        return view('karyawan.izin.create');
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $karyawan = $user->karyawan;
        abort_if(! $karyawan, 403, 'Profil karyawan tidak ditemukan.');
        abort_if($karyawan->status !== 'aktif', 403, 'Akun karyawan Anda berstatus nonaktif.');

        $validated = $request->validate([
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jenis' => 'required|in:sakit,cuti,keperluan_lain',
            'keterangan' => 'nullable|string|max:500',
            'file_lampiran' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $filePath = null;

        if ($request->hasFile('file_lampiran')) {
            $filePath = $request->file('file_lampiran')
                ->store('lampiran-izin', 'local');
        }

        Izin::create([
            'karyawan_id' => $karyawan->id,
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'jenis' => $validated['jenis'],
            'keterangan' => $validated['keterangan'] ?? null,
            'file_lampiran' => $filePath,
        ]);

        return redirect()->route('karyawan.izin.index')
            ->with('success', 'Pengajuan izin berhasil dikirim! Menunggu persetujuan admin.');
    }

    public function show(Izin $izin)
    {
        // Pastikan karyawan hanya bisa lihat izin miliknya
        $karyawan = auth()->user()->karyawan;
        abort_if(! $karyawan || $izin->karyawan_id !== $karyawan->id, 403);

        return view('karyawan.izin.show', compact('izin'));
    }
}
