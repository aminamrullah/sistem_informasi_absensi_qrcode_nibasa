<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Models\AktivitasAnak;
use App\Models\Anak;
use App\Models\LokasiKantor;
use App\Models\PresensiAnak;
use App\Models\Tagihan;
use App\Models\TumbuhKembang;
use App\Services\GeofenceService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function __construct(
        protected GeofenceService $geofenceService
    ) {}

    public function dashboard(): View
    {
        $user = auth()->user();
        $orangTua = $user->orangTua;
        $anakList = $orangTua
            ? $orangTua->anak()->with(['pengasuh', 'tumbuhKembang' => fn ($q) => $q->latest('tanggal_ukur')->take(1)])->get()
            : collect();

        $anakIds = $anakList->pluck('id');

        $presensiHariIni = PresensiAnak::with('anak')
            ->whereIn('anak_id', $anakIds)
            ->whereDate('tanggal', today())
            ->get();

        $aktivitasTerbaru = AktivitasAnak::with(['anak', 'pengasuh'])
            ->whereIn('anak_id', $anakIds)
            ->latest('tanggal')
            ->latest('waktu')
            ->take(8)
            ->get();

        $tagihanBelumLunas = Tagihan::with('anak')
            ->where('orang_tua_id', $orangTua?->id ?? 0)
            ->where('status', '!=', 'lunas')
            ->orderBy('tanggal_jatuh_tempo')
            ->get();

        return view('orang-tua.dashboard', compact(
            'orangTua',
            'anakList',
            'presensiHariIni',
            'aktivitasTerbaru',
            'tagihanBelumLunas'
        ));
    }

    public function aktivitas(Request $request): View
    {
        $orangTua = auth()->user()->orangTua;
        $anakList = $orangTua ? $orangTua->anak : collect();
        $anakIds = $anakList->pluck('id');

        $aktivitasList = AktivitasAnak::with(['anak', 'pengasuh'])
            ->whereIn('anak_id', $anakIds)
            ->when($request->anak_id, fn ($q) => $q->where('anak_id', $request->anak_id))
            ->when($request->tanggal, fn ($q) => $q->whereDate('tanggal', $request->tanggal))
            ->latest('tanggal')
            ->latest('waktu')
            ->paginate(15)
            ->withQueryString();

        return view('orang-tua.aktivitas', compact('anakList', 'aktivitasList'));
    }

    public function tumbuhKembang(Request $request): View
    {
        $orangTua = auth()->user()->orangTua;
        $anakList = $orangTua ? $orangTua->anak : collect();
        $anakId = $request->input('anak_id', $anakList->first()?->id);

        $anakTerpilih = $anakList->firstWhere('id', (int) $anakId) ?? $anakList->first();
        $riwayat = $anakTerpilih
            ? TumbuhKembang::where('anak_id', $anakTerpilih->id)->orderBy('tanggal_ukur')->get()
            : collect();

        return view('orang-tua.tumbuh-kembang', compact('anakList', 'anakTerpilih', 'riwayat'));
    }

    public function downloadLaporanAnakPdf(Anak $anak): Response
    {
        $orangTua = auth()->user()->orangTua;
        abort_if(! $orangTua || $anak->orang_tua_id !== $orangTua->id, 403);

        $anak->load([
            'orangTua',
            'pengasuh',
            'aktivitasAnak' => fn ($q) => $q->latest('tanggal')->latest('waktu')->take(25),
            'tumbuhKembang' => fn ($q) => $q->orderBy('tanggal_ukur'),
            'presensiAnak' => fn ($q) => $q->latest('tanggal')->take(14),
        ]);

        $pdf = Pdf::loadView('daycare.laporan-anak-pdf', compact('anak'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("buku-penghubung-{$anak->kode_anak}.pdf");
    }

    public function presensi(): View
    {
        $orangTua = auth()->user()->orangTua;
        $anakList = $orangTua ? $orangTua->anak()->where('status', 'aktif')->get() : collect();
        $anakIds = $anakList->pluck('id');

        $presensiHariIni = PresensiAnak::with('anak')
            ->whereIn('anak_id', $anakIds)
            ->whereDate('tanggal', today())
            ->get()
            ->keyBy('anak_id');

        $presensiList = PresensiAnak::with('anak')
            ->whereIn('anak_id', $anakIds)
            ->latest('tanggal')
            ->paginate(20);

        return view('orang-tua.presensi', compact('anakList', 'presensiHariIni', 'presensiList'));
    }

    public function scanPresensi(): View
    {
        $orangTua = auth()->user()->orangTua;
        $anakList = $orangTua ? $orangTua->anak()->where('status', 'aktif')->get() : collect();
        $anakIds = $anakList->pluck('id');

        $presensiHariIni = PresensiAnak::whereIn('anak_id', $anakIds)
            ->whereDate('tanggal', today())
            ->get()
            ->keyBy('anak_id');

        $lokasiKantor = LokasiKantor::lokasiUtama();

        return view('orang-tua.scan', compact('orangTua', 'anakList', 'presensiHariIni', 'lokasiKantor'));
    }

    public function prosesScanPresensi(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'anak_id' => ['required', 'exists:tb_anak,id'],
            'qr_token' => ['required', 'string', 'max:64'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'suhu_tubuh' => ['nullable', 'numeric', 'between:34,42'],
            'pengantar_penjemput' => ['nullable', 'string', 'max:100'],
        ]);

        $orangTua = auth()->user()->orangTua;
        $anak = Anak::where('id', $validated['anak_id'])
            ->where('orang_tua_id', $orangTua?->id ?? 0)
            ->where('status', 'aktif')
            ->first();

        if (! $anak) {
            return response()->json([
                'success' => false,
                'type' => 'error',
                'message' => 'Data siswa tidak ditemukan atau tidak terhubung dengan akun Anda.',
            ], 403);
        }

        $lokasi = LokasiKantor::where('qr_token', trim($validated['qr_token']))
            ->where('is_active', true)
            ->first();

        if (! $lokasi) {
            return response()->json([
                'success' => false,
                'type' => 'error',
                'message' => 'QR Code Pintu Masuk Nibasa tidak dikenali atau sudah tidak aktif.',
            ], 422);
        }

        if ($request->filled('latitude') && $request->filled('longitude')) {
            $jarakMeter = (int) round($this->geofenceService->hitungJarakMeter(
                (float) $validated['latitude'],
                (float) $validated['longitude'],
                $lokasi->latitude,
                $lokasi->longitude
            ));

            if ($jarakMeter > $lokasi->radius_meter) {
                return response()->json([
                    'success' => false,
                    'type' => 'out_of_radius',
                    'message' => "Anda berada {$jarakMeter} meter dari {$lokasi->nama_lokasi} (Batas maksimal: {$lokasi->radius_meter} meter). Silakan scan QR di area pintu masuk Nibasa.",
                ], 422);
            }
        } else {
            return response()->json([
                'success' => false,
                'type' => 'gps_required',
                'message' => 'Akses lokasi GPS tidak terdeteksi. Harap izinkan akses lokasi pada browser HP Anda untuk memvalidasi kehadiran di pintu masuk Nibasa.',
            ], 422);
        }

        $sekarang = now();
        $namaPengantarPenjemput = trim((string) ($validated['pengantar_penjemput'] ?? '')) ?: $orangTua->nama_lengkap;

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
                    'pengantar' => $namaPengantarPenjemput,
                    'dicatat_oleh' => auth()->id(),
                ]
            );

            return response()->json([
                'success' => true,
                'mode' => 'datang',
                'message' => "Absen MASUK ananda {$anak->nama_lengkap} berhasil dicatat pukul {$sekarang->format('H:i')} WIB.",
                'data' => $presensi->load('anak'),
            ]);
        }

        if (empty($presensi->jam_jemput)) {
            $presensi->update([
                'jam_jemput' => $sekarang->format('H:i'),
                'penjemput' => $namaPengantarPenjemput,
                'dicatat_oleh' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'mode' => 'jemput',
                'message' => "Absen PENJEMPUTAN ananda {$anak->nama_lengkap} terdeteksi & tercatat pukul {$sekarang->format('H:i')} WIB.",
                'data' => $presensi->load('anak'),
            ]);
        }

        return response()->json([
            'success' => false,
            'mode' => 'selesai',
            'message' => "Ananda {$anak->nama_lengkap} sudah tercatat masuk ({$presensi->jam_datang}) dan dijemput ({$presensi->jam_jemput}) hari ini.",
        ]);
    }

    public function tagihan(): View
    {
        $orangTua = auth()->user()->orangTua;
        $tagihanList = Tagihan::with('anak')
            ->where('orang_tua_id', $orangTua?->id ?? 0)
            ->latest('tahun')
            ->latest('bulan')
            ->paginate(12);

        return view('orang-tua.tagihan', compact('tagihanList'));
    }

    public function uploadBukti(Request $request, Tagihan $tagihan): RedirectResponse
    {
        $orangTua = auth()->user()->orangTua;
        abort_if(! $orangTua || $tagihan->orang_tua_id !== $orangTua->id, 403);

        $validated = $request->validate([
            'metode_pembayaran' => ['required', 'string', 'max:50'],
            'bukti_bayar' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        if ($tagihan->bukti_bayar && Storage::disk('local')->exists($tagihan->bukti_bayar)) {
            Storage::disk('local')->delete($tagihan->bukti_bayar);
        }

        // Remediation Plan UU PDP: Bukti transaksi disimpan di private disk (local), bukan public disk
        $path = $request->file('bukti_bayar')->store('private-bukti-bayar', 'local');

        $tagihan->update([
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'bukti_bayar' => $path,
            'status' => 'menunggu_verifikasi',
            'tanggal_bayar' => now(),
        ]);

        return back()->with('success', "Bukti pembayaran {$tagihan->kode_tagihan} berhasil diunggah dan menunggu verifikasi Admin.");
    }

    public function downloadInvoicePdf(Tagihan $tagihan): Response
    {
        $orangTua = auth()->user()->orangTua;
        abort_if(! $orangTua || $tagihan->orang_tua_id !== $orangTua->id, 403);

        $tagihan->load(['anak', 'orangTua']);
        $pdf = Pdf::loadView('orang-tua.invoice-pdf', compact('tagihan'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("invoice-{$tagihan->kode_tagihan}.pdf");
    }

    public function profil(): View
    {
        $user = auth()->user();
        $orangTua = $user->orangTua;
        $anakList = $orangTua ? $orangTua->anak : collect();

        return view('orang-tua.profil', compact('user', 'orangTua', 'anakList'));
    }

    public function updateProfil(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $orangTua = $user->orangTua;
        abort_if(! $orangTua, 404);

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:500'],
            'domisili_kecamatan' => ['required', 'string', 'max:100'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $orangTua->update([
            'nama_lengkap' => $validated['nama_lengkap'],
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat'],
            'domisili_kecamatan' => $validated['domisili_kecamatan'],
        ]);

        $user->name = $validated['nama_lengkap'];
        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        $user->save();

        return back()->with('success', 'Profil Orang Tua berhasil diperbarui.');
    }

    /**
     * Hak Subjek Data (UU PDP): Orang tua dapat mencabut atau mengaktifkan izin publikasi foto anak.
     */
    public function updateConsent(Request $request, Anak $anak): RedirectResponse
    {
        $orangTua = auth()->user()->orangTua;
        abort_if(! $orangTua || $anak->orang_tua_id !== $orangTua->id, 403);

        $anak->update([
            'consent_foto_web' => $request->boolean('consent_foto_web'),
            'consent_signed_at' => now(),
        ]);

        return back()->with('success', "Preferensi persetujuan privasi foto untuk {$anak->nama_lengkap} telah diperbarui.");
    }

    public function kartuQr(Anak $anak): View
    {
        $orangTua = auth()->user()->orangTua;
        abort_if(! $orangTua || $anak->orang_tua_id !== $orangTua->id, 403);

        $anak->ensureQrToken();

        return view('orang-tua.kartu-qr', compact('anak', 'orangTua'));
    }
}
