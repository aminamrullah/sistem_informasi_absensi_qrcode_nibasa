<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Services\NotifikasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function __construct(
        protected NotifikasiService $notifikasiService
    ) {}

    public function create(): View
    {
        return view('public.pendaftaran');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_orang_tua' => ['required', 'string', 'max:120'],
            'email_orang_tua' => ['required', 'string', 'email:rfc', 'max:255'],
            'no_hp_orang_tua' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:500'],
            'domisili_kecamatan' => ['required', 'string', 'max:100'],
            'hubungan' => ['required', 'in:ayah,ibu,wali'],
            'nama_anak' => ['required', 'string', 'max:120'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tanggal_lahir_anak' => ['required', 'date', 'before:today'],
            'paket_layanan' => ['required', 'in:fullday,halfday,reguler'],
            'alergi_catatan_medis' => ['nullable', 'string', 'max:1000'],
            'catatan_tambahan' => ['nullable', 'string', 'max:1000'],
            'consent_privasi_uupdp' => ['accepted'],
            'consent_foto_publikasi' => ['nullable', 'boolean'],
        ], [
            'consent_privasi_uupdp.accepted' => 'Persetujuan Kebijakan Privasi & Pemrosesan Data Pribadi Anak (UU PDP) wajib disetujui.',
        ]);

        $kode = 'REG-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));

        $pendaftaran = Pendaftaran::create([
            'kode_pendaftaran' => $kode,
            'nama_orang_tua' => $validated['nama_orang_tua'],
            'email_orang_tua' => Str::lower(trim($validated['email_orang_tua'])),
            'no_hp_orang_tua' => $validated['no_hp_orang_tua'],
            'alamat' => $validated['alamat'],
            'domisili_kecamatan' => $validated['domisili_kecamatan'],
            'hubungan' => $validated['hubungan'],
            'nama_anak' => $validated['nama_anak'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'tanggal_lahir_anak' => $validated['tanggal_lahir_anak'],
            'paket_layanan' => $validated['paket_layanan'],
            'alergi_catatan_medis' => $validated['alergi_catatan_medis'] ?? null,
            'catatan_tambahan' => $validated['catatan_tambahan'] ?? null,
            'consent_privasi_uupdp' => true,
            'consent_foto_publikasi' => $request->boolean('consent_foto_publikasi'),
            'consent_ip' => $request->ip(),
            'consent_at' => now(),
            'status' => 'pending',
        ]);

        $this->notifikasiService->kirimKonfirmasiPendaftaran(
            $pendaftaran,
            "Terima kasih {$pendaftaran->nama_orang_tua}, pendaftaran ananda {$pendaftaran->nama_anak} telah kami terima dengan kode {$kode}. Tim Admin Nibasa Shibyan Daycare akan segera melakukan verifikasi."
        );

        return redirect()
            ->route('pendaftaran.cek', ['kode' => $kode])
            ->with('success', "Pendaftaran berhasil dikirim! Simpan kode pendaftaran Anda: {$kode}");
    }

    public function cekStatus(Request $request): View
    {
        $kode = trim((string) $request->input('kode'));
        $pendaftaran = null;

        if ($kode !== '') {
            $pendaftaran = Pendaftaran::where('kode_pendaftaran', $kode)->first();
        }

        return view('public.cek-status', compact('kode', 'pendaftaran'));
    }
}
