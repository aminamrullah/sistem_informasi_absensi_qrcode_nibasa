<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $query = Absensi::with(['karyawan', 'shift'])
            ->when($request->tanggal, fn ($q) => $q->whereDate('tanggal', $request->tanggal))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->karyawan_id, fn ($q) => $q->where('karyawan_id', $request->karyawan_id));

        if (! $request->tanggal) {
            $query->whereDate('tanggal', today());
        }

        $absensi = $query->latest('tanggal')->paginate(20)->withQueryString();
        $karyawan = Karyawan::where('status', 'aktif')->orderBy('nama_lengkap')->get();

        return view('admin.absensi.index', compact('absensi', 'karyawan'));
    }

    public function edit(Absensi $absensi)
    {
        $shifts = Shift::where('is_active', true)->get();

        return view('admin.absensi.edit', compact('absensi', 'shifts'));
    }

    public function update(Request $request, Absensi $absensi)
    {
        $validated = $request->validate([
            'waktu_masuk' => 'nullable|date_format:Y-m-d\TH:i',
            'waktu_keluar' => 'nullable|date_format:Y-m-d\TH:i|after_or_equal:waktu_masuk',
            'status' => 'required|in:hadir,terlambat,izin,alpha',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'waktu_keluar.after_or_equal' => 'Waktu keluar tidak boleh lebih awal dari waktu masuk.',
        ]);

        $data = [
            'status' => $validated['status'],
            'keterangan' => $validated['keterangan'] ?? null,
            'waktu_masuk' => $validated['waktu_masuk'] ?? null,
            'waktu_keluar' => $validated['waktu_keluar'] ?? null,
        ];

        if ($request->waktu_masuk && $request->waktu_keluar) {
            $masuk = Carbon::parse($request->waktu_masuk);
            $keluar = Carbon::parse($request->waktu_keluar);
            $data['durasi_menit'] = (int) $masuk->diffInMinutes($keluar);
        }

        $absensi->update($data);

        return redirect()->route('admin.absensi.index')
            ->with('success', 'Data absensi berhasil diperbarui!');
    }
}
