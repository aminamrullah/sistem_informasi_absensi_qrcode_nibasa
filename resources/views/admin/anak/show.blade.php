@extends('layouts.app')
@section('title', 'Profil Anak - ' . $anak->nama_lengkap)

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h2 class="text-xl font-bold text-gray-800">{{ $anak->nama_lengkap }}</h2>
        <p class="text-sm text-gray-500">{{ $anak->kode_anak }} • Usia {{ $anak->labelUsia() }} ({{ ucfirst($anak->kelompok_usia) }}) • Paket {{ ucfirst($anak->paket_layanan) }}</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.anak.pdf', $anak) }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold">Ekspor Laporan PDF</a>
        <a href="{{ route('admin.anak.edit', $anak) }}" class="px-4 py-2 rounded-xl bg-pink-600 text-white text-xs font-bold">Edit Profil</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl border border-gray-200 p-5 space-y-3 text-sm">
        <h3 class="font-bold text-gray-800 border-b border-gray-100 pb-2">Informasi & Kepatuhan UU PDP</h3>
        <div><span class="text-gray-400 text-xs block">Orang Tua / Wali</span><strong>{{ $anak->orangTua?->nama_lengkap }}</strong> ({{ $anak->orangTua?->no_hp }})</div>
        <div><span class="text-gray-400 text-xs block">Pengasuh</span><strong>{{ $anak->pengasuh?->nama_lengkap ?? '-' }}</strong></div>
        <div><span class="text-gray-400 text-xs block">Catatan Medis / Alergi</span><span class="text-amber-700">{{ $anak->alergi_catatan_medis ?: 'Tidak ada alergi tercatat' }}</span></div>
        <div class="pt-2 border-t border-gray-100 text-xs space-y-1">
            <div>Consent Data Medis: <strong class="{{ $anak->consent_data_medis ? 'text-emerald-600' : 'text-red-600' }}">{{ $anak->consent_data_medis ? 'Disetujui' : 'Belum' }}</strong></div>
            <div>Consent Foto Web: <strong class="{{ $anak->consent_foto_web ? 'text-emerald-600' : 'text-gray-600' }}">{{ $anak->consent_foto_web ? 'Diizinkan' : 'Dibatasi (Privat)' }}</strong></div>
        </div>
    </div>

    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl border border-gray-200 p-5">
            <h3 class="font-bold text-gray-800 mb-3">Buku Penghubung Terbaru</h3>
            <div class="space-y-3">
                @forelse($anak->aktivitasAnak as $akt)
                    <div class="p-3 rounded-xl bg-gray-50 border border-gray-100 text-sm">
                        <div class="flex justify-between text-xs text-gray-500 mb-1">
                            <span class="font-bold text-pink-600 uppercase">{{ $akt->kategori }} • {{ $akt->mood }}</span>
                            <span>{{ $akt->tanggal->format('d/m/Y') }} {{ $akt->waktu }}</span>
                        </div>
                        <div class="font-bold text-gray-800">{{ $akt->judul }}</div>
                        <p class="text-xs text-gray-600 mt-0.5">{{ $akt->deskripsi }}</p>
                    </div>
                @empty
                    <p class="text-xs text-gray-400">Belum ada catatan aktivitas.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-5">
            <h3 class="font-bold text-gray-800 mb-3">Riwayat Growth Tracker</h3>
            <div class="table-responsive">
                <table class="w-full text-xs text-left">
                    <thead class="bg-gray-50 text-gray-500 uppercase">
                        <tr><th class="p-2.5">Tanggal</th><th class="p-2.5">Usia</th><th class="p-2.5">BB (kg)</th><th class="p-2.5">TB (cm)</th><th class="p-2.5">Status Gizi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($anak->tumbuhKembang as $tk)
                            <tr>
                                <td class="p-2.5">{{ $tk->tanggal_ukur->format('d M Y') }}</td>
                                <td class="p-2.5">{{ $tk->usia_bulan }} bln</td>
                                <td class="p-2.5 font-bold">{{ $tk->berat_badan_kg }}</td>
                                <td class="p-2.5 font-bold">{{ $tk->tinggi_badan_cm }}</td>
                                <td class="p-2.5 capitalize">{{ str_replace('_', ' ', $tk->status_gizi) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-4 text-center text-gray-400">Belum ada pengukuran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

