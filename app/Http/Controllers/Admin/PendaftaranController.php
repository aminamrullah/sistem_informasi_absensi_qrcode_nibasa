<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anak;
use App\Models\OrangTua;
use App\Models\Pendaftaran;
use App\Models\User;
use App\Services\NotifikasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function __construct(
        protected NotifikasiService $notifikasiService
    ) {}

    public function index(Request $request): View
    {
        $pendaftaran = Pendaftaran::with(['verifikator', 'anak'])
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.pendaftaran.index', compact('pendaftaran'));
    }

    public function approve(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        if ($pendaftaran->status === 'diterima') {
            return back()->with('error', 'Pendaftaran ini sudah disetujui sebelumnya.');
        }

        $anak = DB::transaction(function () use ($pendaftaran) {
            $user = User::where('email', $pendaftaran->email_orang_tua)->first();

            if (! $user) {
                $user = User::create([
                    'name' => $pendaftaran->nama_orang_tua,
                    'email' => $pendaftaran->email_orang_tua,
                    'password' => Hash::make('orangtua123'),
                    'role' => 'orang_tua',
                ]);
            }

            $orangTua = OrangTua::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nama_lengkap' => $pendaftaran->nama_orang_tua,
                    'no_hp' => $pendaftaran->no_hp_orang_tua,
                    'alamat' => $pendaftaran->alamat,
                    'domisili_kecamatan' => $pendaftaran->domisili_kecamatan,
                    'hubungan' => $pendaftaran->hubungan,
                ]
            );

            $nextNumber = Anak::max('id') + 1;
            $kodeAnak = sprintf('ANK-%s-%03d', now()->format('Y'), $nextNumber);

            $anak = Anak::create([
                'orang_tua_id' => $orangTua->id,
                'kode_anak' => $kodeAnak,
                'nama_lengkap' => $pendaftaran->nama_anak,
                'jenis_kelamin' => $pendaftaran->jenis_kelamin,
                'tanggal_lahir' => $pendaftaran->tanggal_lahir_anak,
                'kelompok_usia' => Anak::tentukanKelompokUsia($pendaftaran->tanggal_lahir_anak),
                'paket_layanan' => $pendaftaran->paket_layanan,
                'alergi_catatan_medis' => $pendaftaran->alergi_catatan_medis,
                'domisili_kecamatan' => $pendaftaran->domisili_kecamatan,
                'consent_foto_web' => $pendaftaran->consent_foto_publikasi,
                'consent_data_medis' => $pendaftaran->consent_privasi_uupdp,
                'consent_signed_at' => $pendaftaran->consent_at ?? now(),
                'status' => 'aktif',
            ]);

            $pendaftaran->update([
                'status' => 'diterima',
                'diverifikasi_oleh' => auth()->id(),
                'anak_id' => $anak->id,
                'catatan_admin' => 'Diterima & akun Portal Orang Tua aktif.',
            ]);

            return $anak;
        });

        $this->notifikasiService->kirimKonfirmasiPendaftaran(
            $pendaftaran->fresh(),
            "Selamat {$pendaftaran->nama_orang_tua}! Pendaftaran ananda {$anak->nama_lengkap} ({$anak->kode_anak}) di Nibasa Shibyan Daycare telah DISETUJUI. Silakan login Portal Orang Tua menggunakan email {$pendaftaran->email_orang_tua} (password default: orangtua123, harap segera diganti)."
        );

        return back()->with('success', "Pendaftaran {$pendaftaran->nama_anak} disetujui! Akun Portal Orang Tua siap digunakan.");
    }

    public function reject(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        $validated = $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        $pendaftaran->update([
            'status' => 'ditolak',
            'diverifikasi_oleh' => auth()->id(),
            'catatan_admin' => $validated['catatan_admin'] ?? 'Kuota kelas saat ini penuh.',
        ]);

        $this->notifikasiService->kirimKonfirmasiPendaftaran(
            $pendaftaran->fresh(),
            "Mohon maaf {$pendaftaran->nama_orang_tua}, pendaftaran {$pendaftaran->kode_pendaftaran} belum dapat kami terima. Alasan: {$pendaftaran->catatan_admin}"
        );

        return back()->with('success', 'Status pendaftaran diperbarui menjadi ditolak.');
    }
}
