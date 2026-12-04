@extends('layouts.app')
@section('title', 'Dashboard Saya')
@section('content')

{{-- Greeting & Profil Singkat --}}
<div class="mb-6 bg-white rounded-2xl border border-gray-200 shadow-sm p-4 sm:p-5 flex items-center justify-between gap-4">
    <div class="flex items-center gap-4">
        <a href="{{ route('karyawan.profil') }}" class="relative group flex-shrink-0" title="Klik untuk edit profil">
            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-br from-pink-500 to-pink-600 text-white flex items-center justify-center font-bold text-xl shadow-md shadow-pink-500/20 overflow-hidden ring-2 ring-pink-100 group-hover:ring-pink-400 transition-all">
                @if($karyawan->foto_url)
                    <img src="{{ $karyawan->foto_url }}" alt="{{ $karyawan->nama_lengkap }}" class="w-full h-full object-cover">
                @else
                    {{ strtoupper(substr($karyawan->nama_lengkap, 0, 1)) }}
                @endif
            </div>
            <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-white rounded-full flex items-center justify-center shadow-sm">
                <span class="w-3 h-3 bg-emerald-500 rounded-full"></span>
            </div>
        </a>
        <div>
            <h2 class="text-base sm:text-lg font-bold text-gray-900 leading-tight">
                Selamat {{ now()->hour < 12 ? 'Pagi' : (now()->hour < 15 ? 'Siang' : (now()->hour < 18 ? 'Sore' : 'Malam')) }},
                <span class="text-pink-600">{{ $karyawan->nama_lengkap }}</span>
            </h2>
            <div class="flex flex-wrap items-center gap-2 mt-1 text-xs text-gray-500">
                <span class="font-mono bg-pink-50 text-pink-700 px-2 py-0.5 rounded-md font-semibold">{{ $karyawan->nik }}</span>
                <span>•</span>
                <span class="capitalize">{{ $karyawan->jabatan }} ({{ $karyawan->divisi ?? 'Umum' }})</span>
                <span class="hidden sm:inline">•</span>
                <span class="hidden sm:inline">{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>
        </div>
    </div>
    <div class="hidden sm:block">
        <a href="{{ route('karyawan.profil') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-pink-600 hover:text-pink-700 bg-pink-50 hover:bg-pink-100 px-3.5 py-2 rounded-xl transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Profil Saya
        </a>
    </div>
</div>

{{-- Status Hari Ini --}}
<div class="mb-6">
    @if($absensiHariIni)
        @php
            $isLate   = $absensiHariIni->status === 'terlambat';
            $isPulang = !is_null($absensiHariIni->waktu_keluar);
        @endphp
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="h-1 {{ $isLate ? 'bg-amber-500' : 'bg-pink-500' }}"></div>
            <div class="p-5">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-medium uppercase tracking-wider {{ $isLate ? 'text-amber-600' : 'text-pink-600' }} mb-1">
                            {{ $isPulang ? 'Sudah Absen Keluar' : ($isLate ? 'Hadir - Terlambat' : 'Sudah Absen Masuk') }}
                        </div>
                        <div class="text-3xl font-bold font-mono text-gray-900">
                            {{ $isPulang ? $absensiHariIni->waktu_keluar->format('H:i') : $absensiHariIni->waktu_masuk->format('H:i') }}
                        </div>
                        <div class="text-sm text-gray-500 mt-2 flex flex-wrap gap-x-4 gap-y-1">
                            <span>Masuk: <strong class="font-mono text-gray-700">{{ $absensiHariIni->waktu_masuk?->format('H:i:s') }}</strong></span>
                            @if($isPulang)
                                <span>Keluar: <strong class="font-mono text-gray-700">{{ $absensiHariIni->waktu_keluar->format('H:i:s') }}</strong></span>
                                <span>Durasi: <strong class="text-gray-700">{{ intdiv($absensiHariIni->durasi_kerja_menit ?? $absensiHariIni->durasi_menit ?? 0, 60) }}j {{ ($absensiHariIni->durasi_kerja_menit ?? $absensiHariIni->durasi_menit ?? 0) % 60 }}m</strong></span>
                            @endif
                            @if($isLate && $absensiHariIni->terlambat_menit)
                                <span class="bg-amber-50 text-amber-700 px-2 py-0.5 rounded-md text-xs font-medium">
                                    +{{ $absensiHariIni->terlambat_menit }} menit terlambat
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 {{ $isLate ? 'bg-amber-50' : 'bg-gradient-to-br from-pink-100 to-pink-50' }}">
                        @if($isPulang)
                            <svg class="w-6 h-6 {{ $isLate ? 'text-amber-500' : 'text-pink-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        @else
                            <svg class="w-6 h-6 {{ $isLate ? 'text-amber-500' : 'text-pink-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @endif
                    </div>
                </div>

                @if(!$isPulang)
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <a href="{{ route('karyawan.absensi.index') }}"
                            class="inline-flex items-center justify-center gap-2 w-full bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white font-semibold text-sm px-4 py-2.5 rounded-xl shadow-md shadow-pink-500/25 transition active:scale-[0.98]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Buka Kamera untuk Absen Pulang
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-pink-200 shadow-sm overflow-hidden">
            <div class="h-1.5 bg-gradient-to-r from-pink-500 to-rose-400"></div>
            <div class="p-5">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-pink-600 mb-1">Presensi Hari Ini</div>
                        <div class="text-xl font-bold text-gray-900">Belum Absen Masuk</div>
                        <div class="text-xs text-gray-500 mt-1">Arahkan kamera ponsel ke QR Code yang tertempel di Nibasa.</div>
                    </div>
                    <div class="w-12 h-12 bg-pink-50 rounded-2xl flex items-center justify-center flex-shrink-0 text-pink-500">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-gray-100">
                    <a href="{{ route('karyawan.absensi.index') }}"
                        class="inline-flex items-center justify-center gap-2 w-full bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white font-bold text-sm px-4 py-3 rounded-xl shadow-lg shadow-pink-500/30 transition transform active:scale-[0.98]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Buka Kamera Scanner Meja TU
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- Statistik Bulan Ini --}}
<div class="grid grid-cols-3 gap-3 md:gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 text-center">
        <div class="w-10 h-10 bg-gradient-to-br from-pink-100 to-pink-50 rounded-xl flex items-center justify-center mx-auto mb-2">
            <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div class="text-2xl font-bold text-gray-900">{{ $totalHadirBulanIni }}</div>
        <div class="text-xs text-gray-500 mt-0.5 font-medium">Hadir</div>
        <div class="text-xs text-gray-500">bulan ini</div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 text-center">
        <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center mx-auto mb-2">
            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div class="text-2xl font-bold text-amber-600">{{ $totalTerlambat }}</div>
        <div class="text-xs text-gray-500 mt-0.5 font-medium">Terlambat</div>
        <div class="text-xs text-gray-500">bulan ini</div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 text-center">
        <div class="w-10 h-10 bg-red-50 rounded-xl flex items-center justify-center mx-auto mb-2">
            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </div>
        <div class="text-2xl font-bold text-red-600">{{ $totalAlpha }}</div>
        <div class="text-xs text-gray-500 mt-0.5 font-medium">Alpha</div>
        <div class="text-xs text-gray-500">bulan ini</div>
    </div>
</div>

{{-- Riwayat Terakhir --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="px-4 md:px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <h2 class="font-semibold text-gray-900">Riwayat 7 Hari Terakhir</h2>
        <a href="{{ route('karyawan.riwayat') }}"
            class="text-xs text-pink-500 hover:text-pink-600 font-medium flex items-center gap-1 transition-colors duration-150">
            Lihat semua
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[480px]">
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr class="text-xs text-gray-600 uppercase tracking-wider">
                    <th class="px-4 md:px-6 py-3 text-left font-semibold">Tanggal</th>
                    <th class="px-4 md:px-6 py-3 text-left font-semibold">Shift</th>
                    <th class="px-4 md:px-6 py-3 text-left font-semibold">Masuk</th>
                    <th class="px-4 md:px-6 py-3 text-left font-semibold">Keluar</th>
                    <th class="px-4 md:px-6 py-3 text-left font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($absensiTerakhir as $abs)
                <tr class="hover:bg-gray-50 transition-colors duration-200">
                    <td class="px-4 md:px-6 py-3.5 font-medium text-gray-700 text-xs">
                        {{ $abs->tanggal->translatedFormat('d M Y') }}
                    </td>
                    <td class="px-4 md:px-6 py-3.5 text-gray-700 text-xs">{{ $abs->shift?->nama_shift ?? '-' }}</td>
                    <td class="px-4 md:px-6 py-3.5 font-mono text-xs text-gray-800">{{ $abs->waktu_masuk?->format('H:i:s') ?? '-' }}</td>
                    <td class="px-4 md:px-6 py-3.5 font-mono text-xs text-gray-800">{{ $abs->waktu_keluar?->format('H:i:s') ?? '-' }}</td>
                    <td class="px-4 md:px-6 py-3.5">
                        @php $c = match($abs->status) {
                            'hadir'     => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/50',
                            'terlambat' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/50',
                            'izin'      => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/50',
                            'alpha'     => 'bg-red-50 text-red-700 ring-1 ring-red-200/50',
                            default     => 'bg-gray-100 text-gray-600',
                        }; @endphp
                        <span class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ $c }}">
                            {{ ucfirst($abs->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center gap-2 text-gray-500">
                            <svg class="w-10 h-10 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <p class="text-sm text-gray-500">Belum ada riwayat absensi</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
