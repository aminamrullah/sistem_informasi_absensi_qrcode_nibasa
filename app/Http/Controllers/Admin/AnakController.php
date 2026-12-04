<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anak;
use App\Models\Karyawan;
use App\Models\OrangTua;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AnakController extends Controller
{
    public function index(Request $request): View
    {
        $anakList = Anak::with(['orangTua.user', 'pengasuh'])
            ->when($request->search, fn ($q) => $q->where('nama_lengkap', 'like', "%{$request->search}%")
                ->orWhere('kode_anak', 'like', "%{$request->search}%"))
            ->when($request->kelompok_usia, fn ($q) => $q->where('kelompok_usia', $request->kelompok_usia))
            ->when($request->paket_layanan, fn ($q) => $q->where('paket_layanan', $request->paket_layanan))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.anak.index', compact('anakList'));
    }

    public function create(): View
    {
        $orangTuaList = OrangTua::orderBy('nama_lengkap')->get();
        $pengasuhList = Karyawan::whereIn('jabatan', ['guru', 'karyawan'])->where('status', 'aktif')->orderBy('nama_lengkap')->get();

        return view('admin.anak.create', compact('orangTuaList', 'pengasuhList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'orang_tua_id' => ['nullable', 'exists:tb_orang_tua,id'],
            'nama_orang_tua' => ['required_without:orang_tua_id', 'nullable', 'string', 'max:120'],
            'email_orang_tua' => ['required_without:orang_tua_id', 'nullable', 'email:rfc', 'unique:tb_user,email'],
            'no_hp_orang_tua' => ['required_without:orang_tua_id', 'nullable', 'string', 'max:20'],
            'alamat_orang_tua' => ['required_without:orang_tua_id', 'nullable', 'string', 'max:500'],
            'domisili_kecamatan' => ['required', 'string', 'max:100'],
            'pengasuh_id' => ['nullable', 'exists:tb_karyawan,id'],
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'nama_panggilan' => ['nullable', 'string', 'max:60'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'paket_layanan' => ['required', 'in:fullday,halfday,reguler'],
            'alergi_catatan_medis' => ['nullable', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
            'consent_foto_web' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            if (! empty($validated['orang_tua_id'])) {
                $orangTua = OrangTua::findOrFail($validated['orang_tua_id']);
            } else {
                $user = User::create([
                    'name' => $validated['nama_orang_tua'],
                    'email' => Str::lower(trim($validated['email_orang_tua'])),
                    'password' => Hash::make('orangtua123'),
                    'role' => 'orang_tua',
                ]);

                $orangTua = OrangTua::create([
                    'user_id' => $user->id,
                    'nama_lengkap' => $validated['nama_orang_tua'],
                    'no_hp' => $validated['no_hp_orang_tua'],
                    'alamat' => $validated['alamat_orang_tua'],
                    'domisili_kecamatan' => $validated['domisili_kecamatan'],
                ]);
            }

            $fotoPath = $request->hasFile('foto')
                ? $request->file('foto')->store('anak-foto', 'public')
                : null;

            $tglLahir = Carbon::parse($validated['tanggal_lahir']);
            $nextNumber = (Anak::max('id') ?? 0) + 1;

            Anak::create([
                'orang_tua_id' => $orangTua->id,
                'pengasuh_id' => $validated['pengasuh_id'] ?? null,
                'kode_anak' => sprintf('ANK-%s-%03d', now()->format('Y'), $nextNumber),
                'nama_lengkap' => $validated['nama_lengkap'],
                'nama_panggilan' => $validated['nama_panggilan'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tanggal_lahir' => $tglLahir,
                'kelompok_usia' => Anak::tentukanKelompokUsia($tglLahir),
                'paket_layanan' => $validated['paket_layanan'],
                'alergi_catatan_medis' => $validated['alergi_catatan_medis'] ?? null,
                'domisili_kecamatan' => $validated['domisili_kecamatan'],
                'foto' => $fotoPath,
                'consent_foto_web' => $request->boolean('consent_foto_web'),
                'consent_data_medis' => true,
                'consent_signed_at' => now(),
                'status' => 'aktif',
            ]);
        });

        return redirect()->route('admin.anak.index')->with('success', 'Data anak berhasil ditambahkan.');
    }

    public function show(Anak $anak): View
    {
        $anak->load([
            'orangTua.user',
            'pengasuh',
            'presensiAnak' => fn ($q) => $q->latest('tanggal')->take(10),
            'aktivitasAnak' => fn ($q) => $q->with('pengasuh')->latest('tanggal')->latest('waktu')->take(15),
            'tumbuhKembang' => fn ($q) => $q->orderBy('tanggal_ukur'),
            'tagihan' => fn ($q) => $q->latest('tahun')->latest('bulan')->take(6),
        ]);

        return view('admin.anak.show', compact('anak'));
    }

    public function edit(Anak $anak): View
    {
        $pengasuhList = Karyawan::whereIn('jabatan', ['guru', 'karyawan'])->where('status', 'aktif')->orderBy('nama_lengkap')->get();

        return view('admin.anak.edit', compact('anak', 'pengasuhList'));
    }

    public function update(Request $request, Anak $anak): RedirectResponse
    {
        $validated = $request->validate([
            'pengasuh_id' => ['nullable', 'exists:tb_karyawan,id'],
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'nama_panggilan' => ['nullable', 'string', 'max:60'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'paket_layanan' => ['required', 'in:fullday,halfday,reguler'],
            'alergi_catatan_medis' => ['nullable', 'string', 'max:1000'],
            'domisili_kecamatan' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:aktif,nonaktif,lulus'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
            'consent_foto_web' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('foto')) {
            if ($anak->foto && Storage::disk('public')->exists($anak->foto)) {
                Storage::disk('public')->delete($anak->foto);
            }
            $anak->foto = $request->file('foto')->store('anak-foto', 'public');
        }

        $tglLahir = Carbon::parse($validated['tanggal_lahir']);

        $anak->update([
            'pengasuh_id' => $validated['pengasuh_id'] ?? null,
            'nama_lengkap' => $validated['nama_lengkap'],
            'nama_panggilan' => $validated['nama_panggilan'] ?? null,
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'tanggal_lahir' => $tglLahir,
            'kelompok_usia' => Anak::tentukanKelompokUsia($tglLahir),
            'paket_layanan' => $validated['paket_layanan'],
            'alergi_catatan_medis' => $validated['alergi_catatan_medis'] ?? null,
            'domisili_kecamatan' => $validated['domisili_kecamatan'],
            'status' => $validated['status'],
            'consent_foto_web' => $request->boolean('consent_foto_web'),
        ]);

        return redirect()->route('admin.anak.show', $anak)->with('success', 'Data anak berhasil diperbarui.');
    }

    public function destroy(Anak $anak): RedirectResponse
    {
        if ($anak->foto && Storage::disk('public')->exists($anak->foto)) {
            Storage::disk('public')->delete($anak->foto);
        }

        $anak->delete();

        return redirect()->route('admin.anak.index')->with('success', 'Data anak berhasil dihapus.');
    }

    public function exportPdf(Anak $anak): Response
    {
        $anak->load([
            'orangTua',
            'pengasuh',
            'aktivitasAnak' => fn ($q) => $q->latest('tanggal')->latest('waktu')->take(25),
            'tumbuhKembang' => fn ($q) => $q->orderBy('tanggal_ukur'),
            'presensiAnak' => fn ($q) => $q->latest('tanggal')->take(14),
        ]);

        $pdf = Pdf::loadView('daycare.laporan-anak-pdf', compact('anak'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("laporan-perkembangan-{$anak->kode_anak}.pdf");
    }

    public function kartuQr(Anak $anak): View
    {
        $anak->ensureQrToken();
        $anak->load('orangTua');

        return view('admin.anak.kartu-qr', compact('anak'));
    }

    public function regenerateQr(Anak $anak): RedirectResponse
    {
        $anak->update([
            'qr_token' => 'NBS-ANAK-'.strtoupper(Str::random(12)),
        ]);

        return back()->with('success', "QR Code untuk ananda {$anak->nama_lengkap} berhasil diperbarui.");
    }
}
