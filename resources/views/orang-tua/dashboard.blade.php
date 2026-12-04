@extends('layouts.app')
@section('title', 'Portal Orang Tua - Beranda')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-gray-100">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">
            Assalamu'alaikum, {{ $orangTua?->nama_lengkap ?? auth()->user()->name }}
        </h2>
        <p class="text-sm text-gray-500 mt-0.5">
            Pantau aktivitas harian, kehadiran, tumbuh kembang, dan administrasi buah hati Anda.
        </p>
    </div>

    <a href="{{ route('orang-tua.presensi.scan') }}"
        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-pink-600 hover:bg-pink-700 active:bg-pink-800 text-white text-sm font-semibold shadow-sm transition shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        <span>Scan QR Masuk / Jemput</span>
    </a>
</div>

{{-- Ringkasan Anak --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
    @forelse($anakList as $anak)
        @php
            $presensi = $presensiHariIni->firstWhere('anak_id', $anak->id);
            $growth = $anak->tumbuhKembang->first();

            $badgeClass = match (strtolower($presensi?->status ?? '')) {
                'hadir' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20',
                'izin', 'sakit' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/20',
                default => $presensi
                    ? 'bg-sky-50 text-sky-700 ring-1 ring-sky-600/20'
                    : 'bg-gray-100 text-gray-600 ring-1 ring-gray-500/15',
            };
        @endphp

        <div class="bg-white rounded-2xl border border-pink-100/90 p-5 shadow-sm hover:border-pink-200 transition flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-3 mb-3.5">
                    <div class="min-w-0">
                        <h3 class="font-bold text-base text-gray-900 truncate">
                            {{ $anak->nama_lengkap }}
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5">
                            {{ $anak->labelUsia() }}
                        </p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold shrink-0 {{ $badgeClass }}">
                        {{ $presensi ? ucfirst($presensi->status) : 'Belum Check-in' }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-2.5 text-xs bg-pink-50/60 border border-pink-100/60 rounded-xl p-3 mb-3.5 tabular-nums">
                    <div class="flex items-center justify-between gap-2 bg-white/80 px-2.5 py-1.5 rounded-lg">
                        <span class="text-gray-500">Datang</span>
                        <strong class="text-gray-800">{{ $presensi?->jam_datang ?? '-' }}</strong>
                    </div>
                    <div class="flex items-center justify-between gap-2 bg-white/80 px-2.5 py-1.5 rounded-lg">
                        <span class="text-gray-500">Jemput</span>
                        <strong class="text-gray-800">{{ $presensi?->jam_jemput ?? '-' }}</strong>
                    </div>
                    <div class="flex items-center justify-between gap-2 bg-white/80 px-2.5 py-1.5 rounded-lg">
                        <span class="text-gray-500">Berat</span>
                        <strong class="text-gray-800">{{ $growth ? $growth->berat_badan_kg . ' kg' : '-' }}</strong>
                    </div>
                    <div class="flex items-center justify-between gap-2 bg-white/80 px-2.5 py-1.5 rounded-lg">
                        <span class="text-gray-500">Tinggi</span>
                        <strong class="text-gray-800">{{ $growth ? $growth->tinggi_badan_cm . ' cm' : '-' }}</strong>
                    </div>
                </div>
            </div>

            <div class="pt-2.5 border-t border-gray-100 flex items-center justify-between gap-2 text-xs">
                <span class="text-gray-500 truncate">
                    Pengasuh: <strong class="font-medium text-gray-700">{{ $anak->pengasuh?->nama_lengkap ?? '-' }}</strong>
                </span>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white rounded-2xl border border-dashed border-gray-200 p-8 text-center">
            <p class="text-sm font-medium text-gray-500">Belum ada data anak yang terhubung dengan akun ini.</p>
        </div>
    @endforelse
</div>

{{-- Aktivitas & Tagihan --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200/90 p-5 shadow-sm">
        <div class="flex items-center justify-between gap-2 mb-4 pb-3 border-b border-gray-100">
            <h3 class="font-bold text-gray-900">Aktivitas Harian Terbaru (Buku Penghubung)</h3>
            <a href="{{ route('orang-tua.aktivitas') }}" class="text-xs font-semibold text-pink-600 hover:text-pink-700 hover:underline shrink-0">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="space-y-3">
            @forelse($aktivitasTerbaru as $akt)
                <div class="p-3.5 rounded-xl bg-gray-50/80 border border-gray-100 hover:bg-gray-50 transition">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-gray-500 mb-1.5">
                        <span class="font-semibold text-pink-600">
                            {{ $akt->anak?->nama_lengkap }} &bull; <span class="uppercase">{{ $akt->kategori }}</span>
                        </span>
                        <span class="tabular-nums text-gray-400">
                            {{ $akt->tanggal->format('d M Y') }}{{ $akt->waktu ? ' • ' . $akt->waktu : '' }}
                        </span>
                    </div>
                    <div class="flex flex-wrap items-baseline gap-2">
                        <h4 class="font-bold text-sm text-gray-900">{{ $akt->judul }}</h4>
                        @if($akt->mood)
                            <span class="text-xs text-gray-500">({{ $akt->mood }})</span>
                        @endif
                    </div>
                    <p class="text-xs text-gray-600 mt-1 leading-relaxed">{{ $akt->deskripsi }}</p>
                </div>
            @empty
                <div class="py-8 text-center text-xs text-gray-400">
                    Belum ada catatan aktivitas terbaru.
                </div>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200/90 p-5 shadow-sm">
        <div class="flex items-center justify-between gap-2 mb-4 pb-3 border-b border-gray-100">
            <h3 class="font-bold text-gray-900">Tagihan Menunggu Pembayaran</h3>
            <a href="{{ route('orang-tua.tagihan') }}" class="text-xs font-semibold text-pink-600 hover:text-pink-700 hover:underline shrink-0">
                Kelola
            </a>
        </div>

        <div class="space-y-3">
            @forelse($tagihanBelumLunas as $tag)
                <div class="p-3.5 rounded-xl border border-amber-200/90 bg-amber-50/60">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-xs font-semibold text-amber-800">{{ $tag->kode_tagihan }}</span>
                        <span class="text-[11px] font-medium text-amber-700 bg-amber-100/80 px-2 py-0.5 rounded-full">
                            Belum Lunas
                        </span>
                    </div>
                    <div class="font-bold text-base text-gray-900 mt-1 tabular-nums">
                        Rp {{ number_format($tag->total_tagihan, 0, ',', '.') }}
                    </div>
                    <div class="text-xs text-gray-600 mt-1">
                        {{ $tag->anak?->nama_lengkap }} &bull; Tempo {{ $tag->tanggal_jatuh_tempo->format('d/m/Y') }}
                    </div>
                </div>
            @empty
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-700 text-xs font-semibold text-center leading-relaxed">
                    Seluruh tagihan bulan ini sudah lunas. Terima kasih!
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection