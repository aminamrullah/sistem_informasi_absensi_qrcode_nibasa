<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\LokasiKantor;
use App\Services\AbsensiService;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function __construct(
        protected AbsensiService $absensiService
    ) {}

    /**
     * Tampilan Scanner Kamera di Smartphone Guru/Karyawan
     */
    public function index()
    {
        $user = auth()->user();
        $karyawan = $user->karyawan;

        if (! $karyawan) {
            return redirect()->route('karyawan.dashboard')
                ->with('error', 'Profil karyawan tidak ditemukan.');
        }

        $absensiHariIni = Absensi::with(['shift', 'lokasiKantor'])
            ->where('karyawan_id', $karyawan->id)
            ->whereDate('tanggal', today())
            ->first();

        $lokasiKantor = LokasiKantor::lokasiUtama();

        return view('karyawan.absensi.scan', compact('karyawan', 'absensiHariIni', 'lokasiKantor'));
    }

    /**
     * Endpoint API pemroses scan QR Meja TU dari kamera HP
     */
    public function prosesScan(Request $request)
    {
        $request->validate([
            'qr_token' => ['required', 'string'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'konfirmasi_pulang' => ['nullable', 'boolean'],
        ]);

        $user = auth()->user();
        $qrToken = trim($request->input('qr_token'));
        $latitude = $request->filled('latitude') ? (float) $request->input('latitude') : null;
        $longitude = $request->filled('longitude') ? (float) $request->input('longitude') : null;
        $konfirmasiPulang = $request->boolean('konfirmasi_pulang', false);

        $result = $this->absensiService->prosesAbsensiKaryawan(
            $user,
            $qrToken,
            $latitude,
            $longitude,
            $konfirmasiPulang
        );

        $statusCode = ($result['success'] ?? false) ? 200 : 422;
        if (($result['type'] ?? '') === 'konfirmasi_pulang') {
            $statusCode = 200;
        }

        return response()->json($result, $statusCode);
    }
}
