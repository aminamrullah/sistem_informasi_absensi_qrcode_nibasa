<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Lembur;
use App\Services\LemburService;
use Illuminate\Http\Request;

class LemburController extends Controller
{
    public function __construct(
        protected LemburService $lemburService
    ) {}

    public function index()
    {
        $karyawan = auth()->user()->karyawan;
        if (! $karyawan) {
            return redirect()->route('karyawan.dashboard')->with('error', 'Profil karyawan tidak ditemukan.');
        }

        $lemburList = Lembur::where('karyawan_id', $karyawan->id)
            ->latest('tanggal')
            ->paginate(15);

        return view('karyawan.lembur.index', compact('lemburList'));
    }

    public function create()
    {
        return view('karyawan.lembur.create');
    }

    public function store(Request $request)
    {
        $karyawan = auth()->user()->karyawan;
        abort_if(! $karyawan, 403, 'Profil karyawan tidak ditemukan.');
        abort_if($karyawan->status !== 'aktif', 403, 'Akun karyawan Anda berstatus nonaktif.');

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i'],
            'alasan_lembur' => ['required', 'string', 'max:500'],
        ]);

        $this->lemburService->ajukanLembur($karyawan, $validated);

        return redirect()->route('karyawan.lembur.index')
            ->with('success', 'Pengajuan lembur berhasil dikirim dan menunggu persetujuan.');
    }
}
