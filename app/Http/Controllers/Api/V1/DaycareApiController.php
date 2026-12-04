<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AktivitasAnak;
use App\Models\Anak;
use App\Models\PresensiAnak;
use App\Models\Tagihan;
use App\Models\TumbuhKembang;
use App\Services\GrowthAnalyzerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DaycareApiController extends Controller
{
    public function __construct(
        protected GrowthAnalyzerService $growthAnalyzer
    ) {}

    public function listAnak(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Anak::with(['orangTua', 'pengasuh']);

        if ($user->isOrangTua()) {
            $query->where('orang_tua_id', $user->orangTua?->id ?? 0);
        }

        return response()->json([
            'success' => true,
            'data' => $query->latest()->get(),
        ]);
    }

    public function detailAnak(Request $request, Anak $anak): JsonResponse
    {
        $user = $request->user();
        if ($user->isOrangTua() && $anak->orang_tua_id !== $user->orangTua?->id) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $anak->load(['orangTua', 'pengasuh', 'presensiAnak' => fn ($q) => $q->latest('tanggal')->take(7), 'tumbuhKembang' => fn ($q) => $q->latest('tanggal_ukur')->take(6)]);

        return response()->json([
            'success' => true,
            'data' => $anak,
        ]);
    }

    public function listPresensiAnak(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = PresensiAnak::with('anak');

        if ($user->isOrangTua()) {
            $anakIds = $user->orangTua?->anak()->pluck('id') ?? collect();
            $query->whereIn('anak_id', $anakIds);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        return response()->json([
            'success' => true,
            'data' => $query->latest('tanggal')->paginate(20),
        ]);
    }

    public function storePresensiAnak(Request $request): JsonResponse
    {
        if (! $request->user()->isPengasuh()) {
            return response()->json(['success' => false, 'message' => 'Hanya pengasuh atau admin yang dapat mencatat presensi anak.'], 403);
        }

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

        $presensi = PresensiAnak::updateOrCreate(
            ['anak_id' => $validated['anak_id'], 'tanggal' => $validated['tanggal']],
            array_merge($validated, ['dicatat_oleh' => $request->user()->id])
        );

        return response()->json([
            'success' => true,
            'message' => 'Presensi anak berhasil disimpan.',
            'data' => $presensi->load('anak'),
        ], 201);
    }

    public function listAktivitasAnak(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = AktivitasAnak::with(['anak', 'pengasuh']);

        if ($user->isOrangTua()) {
            $anakIds = $user->orangTua?->anak()->pluck('id') ?? collect();
            $query->whereIn('anak_id', $anakIds);
        }

        if ($request->filled('anak_id')) {
            $query->where('anak_id', $request->anak_id);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        return response()->json([
            'success' => true,
            'data' => $query->latest('tanggal')->latest('waktu')->paginate(20),
        ]);
    }

    public function storeAktivitasAnak(Request $request): JsonResponse
    {
        if (! $request->user()->isPengasuh()) {
            return response()->json(['success' => false, 'message' => 'Hanya pengasuh atau admin yang dapat mencatat aktivitas harian.'], 403);
        }

        $validated = $request->validate([
            'anak_id' => ['required', 'exists:tb_anak,id'],
            'tanggal' => ['required', 'date'],
            'waktu' => ['required', 'date_format:H:i'],
            'kategori' => ['required', 'in:makan,tidur,kegiatan,kesehatan,toilet,lainnya'],
            'judul' => ['required', 'string', 'max:120'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'mood' => ['required', 'in:ceria,tenang,aktif,mengantuk,rewel'],
        ]);

        $aktivitas = AktivitasAnak::create(array_merge($validated, [
            'pengasuh_id' => $request->user()->karyawan?->id,
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Aktivitas harian anak berhasil dicatat.',
            'data' => $aktivitas->load('anak'),
        ], 201);
    }

    public function listTumbuhKembang(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = TumbuhKembang::with('anak');

        if ($user->isOrangTua()) {
            $anakIds = $user->orangTua?->anak()->pluck('id') ?? collect();
            $query->whereIn('anak_id', $anakIds);
        }

        if ($request->filled('anak_id')) {
            $query->where('anak_id', $request->anak_id);
        }

        return response()->json([
            'success' => true,
            'data' => $query->orderBy('tanggal_ukur')->get(),
        ]);
    }

    public function storeTumbuhKembang(Request $request): JsonResponse
    {
        if (! $request->user()->isPengasuh()) {
            return response()->json(['success' => false, 'message' => 'Hanya pengasuh atau admin yang dapat mencatat tumbuh kembang.'], 403);
        }

        $validated = $request->validate([
            'anak_id' => ['required', 'exists:tb_anak,id'],
            'tanggal_ukur' => ['required', 'date'],
            'berat_badan_kg' => ['required', 'numeric', 'between:2,60'],
            'tinggi_badan_cm' => ['required', 'numeric', 'between:40,160'],
            'lingkar_kepala_cm' => ['nullable', 'numeric', 'between:25,65'],
            'catatan_perkembangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $anak = Anak::findOrFail($validated['anak_id']);
        $usiaBulan = $this->growthAnalyzer->hitungUsiaBulan($anak, now()->parse($validated['tanggal_ukur']));
        $statusGizi = $this->growthAnalyzer->estimasiStatusGizi(
            $usiaBulan,
            (float) $validated['berat_badan_kg'],
            (float) $validated['tinggi_badan_cm']
        );

        $record = TumbuhKembang::create([
            'anak_id' => $anak->id,
            'dicatat_oleh' => $request->user()->id,
            'tanggal_ukur' => $validated['tanggal_ukur'],
            'usia_bulan' => $usiaBulan,
            'berat_badan_kg' => $validated['berat_badan_kg'],
            'tinggi_badan_cm' => $validated['tinggi_badan_cm'],
            'lingkar_kepala_cm' => $validated['lingkar_kepala_cm'] ?? null,
            'status_gizi' => $statusGizi,
            'catatan_perkembangan' => $validated['catatan_perkembangan'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data tumbuh kembang anak berhasil dicatat.',
            'data' => $record->load('anak'),
        ], 201);
    }

    public function listTagihan(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Tagihan::with(['anak', 'orangTua']);

        if ($user->isOrangTua()) {
            $query->where('orang_tua_id', $user->orangTua?->id ?? 0);
        }

        return response()->json([
            'success' => true,
            'data' => $query->latest('tahun')->latest('bulan')->paginate(20),
        ]);
    }

    /**
     * Endpoint dataset terintegrasi untuk pipeline Data Mining (hanya Admin/Pimpinan).
     */
    public function datasetOperasionalAnak(Request $request): JsonResponse
    {
        if (! $request->user()->isAdmin() && ! $request->user()->isPimpinan()) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $anakList = Anak::with(['orangTua', 'tumbuhKembang' => fn ($q) => $q->latest('tanggal_ukur')])
            ->withCount([
                'presensiAnak as total_hadir' => fn ($q) => $q->where('status', 'hadir'),
                'aktivitasAnak as total_aktivitas',
            ])
            ->get()
            ->map(function (Anak $anak) {
                $latestGrowth = $anak->tumbuhKembang->first();

                return [
                    'kode_anak' => $anak->kode_anak,
                    'jenis_kelamin' => $anak->jenis_kelamin,
                    'usia_bulan' => $anak->usiaBulan(),
                    'kelompok_usia' => $anak->kelompok_usia,
                    'paket_layanan' => $anak->paket_layanan,
                    'domisili_kecamatan' => $anak->domisili_kecamatan,
                    'total_hadir' => $anak->total_hadir,
                    'total_aktivitas' => $anak->total_aktivitas,
                    'berat_badan_kg' => $latestGrowth?->berat_badan_kg,
                    'tinggi_badan_cm' => $latestGrowth?->tinggi_badan_cm,
                    'status_gizi' => $latestGrowth?->status_gizi,
                    'status_aktif' => $anak->status,
                ];
            });

        return response()->json([
            'success' => true,
            'total_records' => $anakList->count(),
            'data' => $anakList,
        ]);
    }
}
