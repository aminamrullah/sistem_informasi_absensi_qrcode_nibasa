<?php

namespace App\Http\Controllers\Daycare;

use App\Http\Controllers\Controller;
use App\Models\AktivitasAnak;
use App\Models\Anak;
use App\Models\PresensiAnak;
use App\Models\TumbuhKembang;
use App\Services\GrowthAnalyzerService;
use App\Services\NotifikasiService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OperasionalAnakController extends Controller
{
    public function __construct(
        protected GrowthAnalyzerService $growthAnalyzer,
        protected NotifikasiService $notifikasiService
    ) {}

    public function presensiIndex(Request $request): View
    {
        $tanggal = $request->input('tanggal', today()->toDateString());
        $anakAktif = Anak::with('orangTua')
            ->where('status', 'aktif')
            ->orderBy('nama_lengkap')
            ->get();

        $presensiMap = PresensiAnak::whereDate('tanggal', $tanggal)
            ->get()
            ->keyBy('anak_id');

        return view('daycare.presensi-anak', compact('tanggal', 'anakAktif', 'presensiMap'));
    }

    public function presensiStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'anak_id' => ['required', 'exists:tb_anak,id'],
            'tanggal' => ['required', 'date'],
            'jam_datang' => ['nullable', 'date_format:H:i'],
            'jam_jemput' => ['nullable', 'date_format:H:i'],
            'pengantar' => ['nullable', 'string', 'max:100'],
            'penjemput' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:hadir,izin,sakit,alpha'],
            'suhu_tubuh' => ['nullable', 'numeric', 'between:34,42'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        PresensiAnak::updateOrCreate(
            ['anak_id' => $validated['anak_id'], 'tanggal' => $validated['tanggal']],
            array_merge($validated, ['dicatat_oleh' => auth()->id()])
        );

        return back()->with('success', 'Presensi anak berhasil disimpan.');
    }

    public function scanQr(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'qr_token' => ['required', 'string', 'max:64'],
            'suhu_tubuh' => ['nullable', 'numeric', 'between:34,42'],
            'pengantar_penjemput' => ['nullable', 'string', 'max:100'],
        ]);

        $anak = Anak::with('orangTua')
            ->where('qr_token', trim($validated['qr_token']))
            ->where('status', 'aktif')
            ->first();

        if (! $anak) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code anak tidak dikenali atau status anak tidak aktif.',
            ], 422);
        }

        $sekarang = now();
        $presensi = PresensiAnak::where('anak_id', $anak->id)
            ->whereDate('tanggal', $sekarang->toDateString())
            ->first();

        if (! $presensi || empty($presensi->jam_datang)) {
            $presensi = PresensiAnak::updateOrCreate(
                ['anak_id' => $anak->id, 'tanggal' => $sekarang->toDateString()],
                [
                    'jam_datang' => $sekarang->format('H:i'),
                    'status' => 'hadir',
                    'suhu_tubuh' => $validated['suhu_tubuh'] ?? $presensi?->suhu_tubuh,
                    'pengantar' => $validated['pengantar_penjemput'] ?? $anak->orangTua?->nama_lengkap,
                    'dicatat_oleh' => auth()->id(),
                ]
            );

            return response()->json([
                'success' => true,
                'mode' => 'datang',
                'message' => "Presensi DATANG ananda {$anak->nama_lengkap} tercatat pukul {$sekarang->format('H:i')} WIB.",
                'data' => $presensi->load('anak'),
            ]);
        }

        if (empty($presensi->jam_jemput)) {
            $presensi->update([
                'jam_jemput' => $sekarang->format('H:i'),
                'penjemput' => $validated['pengantar_penjemput'] ?? $anak->orangTua?->nama_lengkap,
                'dicatat_oleh' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'mode' => 'jemput',
                'message' => "Presensi JEMPUT ananda {$anak->nama_lengkap} tercatat pukul {$sekarang->format('H:i')} WIB.",
                'data' => $presensi->load('anak'),
            ]);
        }

        return response()->json([
            'success' => false,
            'mode' => 'selesai',
            'message' => "Ananda {$anak->nama_lengkap} sudah tercatat datang ({$presensi->jam_datang}) dan dijemput ({$presensi->jam_jemput}) hari ini.",
        ]);
    }

    public function kirimPengingatJemput(Anak $anak): RedirectResponse
    {
        $this->notifikasiService->kirimPengingatJemput($anak, 'whatsapp');
        $this->notifikasiService->kirimPengingatJemput($anak, 'email');

        return back()->with('success', "Notifikasi pengingat jemput untuk ananda {$anak->nama_lengkap} berhasil dikirim ke Orang Tua.");
    }

    public function aktivitasIndex(Request $request): View
    {
        $tanggal = $request->input('tanggal', today()->toDateString());
        $anakId = $request->input('anak_id');

        $anakList = Anak::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        $aktivitasList = AktivitasAnak::with(['anak', 'pengasuh'])
            ->when($tanggal, fn ($q) => $q->whereDate('tanggal', $tanggal))
            ->when($anakId, fn ($q) => $q->where('anak_id', $anakId))
            ->latest('tanggal')
            ->latest('waktu')
            ->paginate(20)
            ->withQueryString();

        return view('daycare.aktivitas-anak', compact('tanggal', 'anakId', 'anakList', 'aktivitasList'));
    }

    public function aktivitasStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'anak_id' => ['required', 'exists:tb_anak,id'],
            'tanggal' => ['required', 'date'],
            'waktu' => ['required', 'date_format:H:i'],
            'kategori' => ['required', 'in:makan,tidur,kegiatan,kesehatan,toilet,lainnya'],
            'judul' => ['required', 'string', 'max:120'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'mood' => ['required', 'in:ceria,tenang,aktif,mengantuk,rewel'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
        ]);

        $fotoPath = $request->hasFile('foto')
            ? $request->file('foto')->store('aktivitas-anak', 'public')
            : null;

        AktivitasAnak::create([
            'anak_id' => $validated['anak_id'],
            'pengasuh_id' => auth()->user()->karyawan?->id,
            'tanggal' => $validated['tanggal'],
            'waktu' => $validated['waktu'],
            'kategori' => $validated['kategori'],
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'mood' => $validated['mood'],
            'foto' => $fotoPath,
        ]);

        return back()->with('success', 'Catatan Buku Penghubung berhasil ditambahkan.');
    }

    public function tumbuhKembangIndex(Request $request): View
    {
        $anakList = Anak::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        $anakId = $request->input('anak_id', $anakList->first()?->id);
        $anakTerpilih = $anakId ? Anak::with(['tumbuhKembang' => fn ($q) => $q->orderBy('tanggal_ukur')])->find($anakId) : null;

        $riwayat = TumbuhKembang::with('anak')
            ->when($anakId, fn ($q) => $q->where('anak_id', $anakId))
            ->latest('tanggal_ukur')
            ->paginate(15)
            ->withQueryString();

        return view('daycare.tumbuh-kembang', compact('anakList', 'anakTerpilih', 'anakId', 'riwayat'));
    }

    public function tumbuhKembangStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'anak_id' => ['required', 'exists:tb_anak,id'],
            'tanggal_ukur' => ['required', 'date'],
            'berat_badan_kg' => ['required', 'numeric', 'between:2,60'],
            'tinggi_badan_cm' => ['required', 'numeric', 'between:40,160'],
            'lingkar_kepala_cm' => ['nullable', 'numeric', 'between:25,65'],
            'catatan_perkembangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $anak = Anak::findOrFail($validated['anak_id']);
        $tglUkur = Carbon::parse($validated['tanggal_ukur']);
        $usiaBulan = $this->growthAnalyzer->hitungUsiaBulan($anak, $tglUkur);
        $statusGizi = $this->growthAnalyzer->estimasiStatusGizi(
            $usiaBulan,
            (float) $validated['berat_badan_kg'],
            (float) $validated['tinggi_badan_cm']
        );

        TumbuhKembang::create([
            'anak_id' => $anak->id,
            'dicatat_oleh' => auth()->id(),
            'tanggal_ukur' => $tglUkur,
            'usia_bulan' => $usiaBulan,
            'berat_badan_kg' => $validated['berat_badan_kg'],
            'tinggi_badan_cm' => $validated['tinggi_badan_cm'],
            'lingkar_kepala_cm' => $validated['lingkar_kepala_cm'] ?? null,
            'status_gizi' => $statusGizi,
            'catatan_perkembangan' => $validated['catatan_perkembangan'] ?? null,
        ]);

        return back()->with('success', "Data Growth Tracker {$anak->nama_lengkap} berhasil dicatat ({$statusGizi}).");
    }
}
