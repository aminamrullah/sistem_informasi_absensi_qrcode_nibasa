@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')

{{-- Page heading --}}
<div class="mb-6">
    <h1 class="text-xl font-bold text-gray-800">Dashboard {{ auth()->user()->isPimpinan() ? 'Kepala Sekolah' : 'Admin' }}</h1>
    <p class="text-sm text-gray-500 mt-1">Ringkasan data absensi hari ini</p>
</div>

{{-- Status Presensi Saya Hari Ini (Untuk Admin & Kepala Sekolah) --}}
@php
    $sayaKaryawan = auth()->user()->karyawan;
    $absensiSayaHariIni = $sayaKaryawan ? $sayaKaryawan->absensiHariIni()->with('shift')->first() : null;
    $isSudahPulang = $absensiSayaHariIni && !is_null($absensiSayaHariIni->waktu_keluar);
@endphp
<div class="mb-8 bg-gradient-to-r from-pink-500 via-pink-600 to-rose-500 rounded-2xl p-5 text-white shadow-lg shadow-pink-500/20 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-center gap-4">
        <div class="w-12 h-12 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center flex-shrink-0 text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
        </div>
        <div>
            <div class="text-xs uppercase tracking-wider font-semibold text-pink-100">Presensi Saya Hari Ini • {{ auth()->user()->name }}</div>
            <div class="text-lg font-extrabold tracking-tight">
                @if(!$absensiSayaHariIni)
                    Belum Absen Masuk
                @elseif(!$isSudahPulang)
                    Sudah Masuk (Pukul {{ $absensiSayaHariIni->waktu_masuk?->format('H:i') }} WIB)
                @else
                    Selesai Kerja ({{ $absensiSayaHariIni->waktu_masuk?->format('H:i') }} - {{ $absensiSayaHariIni->waktu_keluar?->format('H:i') }} WIB)
                @endif
            </div>
            <div class="text-xs text-pink-100/80 mt-0.5">Scan QR Code untuk mencatat presensi kehadiran Anda hari ini.</div>
        </div>
    </div>
    <div class="flex-shrink-0">
        <a href="{{ route('karyawan.absensi.index') }}"
            class="inline-flex items-center justify-center gap-2 bg-white hover:bg-pink-50 text-pink-600 font-bold text-xs px-5 py-3 rounded-xl shadow-md transition transform active:scale-95 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            {{ $isSudahPulang ? 'Lihat Status Presensi' : (!$absensiSayaHariIni ? 'Buka Kamera Absen Masuk' : 'Buka Kamera Absen Pulang') }}
        </a>
    </div>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-5 mb-8">
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm hover:shadow-md transition-all duration-300 group">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 bg-gradient-to-br from-pink-100 to-pink-50 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform duration-300">
                <svg class="w-5 h-5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-gray-800">{{ $totalKaryawan }}</div>
                <div class="text-xs text-gray-500 font-semibold">Total Karyawan</div>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-emerald-100 p-5 shadow-sm hover:shadow-md hover:shadow-emerald-100/50 transition-all duration-300 group">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 bg-gradient-to-br from-emerald-100 to-emerald-50 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform duration-300">
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-emerald-600">{{ $totalHadir }}</div>
                <div class="text-xs text-gray-500 font-semibold">Hadir Hari Ini</div>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-amber-100 p-5 shadow-sm hover:shadow-md hover:shadow-amber-100/50 transition-all duration-300 group">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 bg-gradient-to-br from-amber-100 to-amber-50 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform duration-300">
                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-amber-600">{{ $totalTerlambat }}</div>
                <div class="text-xs text-gray-500 font-semibold">Terlambat</div>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-red-100 p-5 shadow-sm hover:shadow-md hover:shadow-red-100/50 transition-all duration-300 group">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 bg-gradient-to-br from-red-100 to-red-50 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform duration-300">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-red-500">{{ $totalAlpha }}</div>
                <div class="text-xs text-gray-500 font-semibold">Belum Absen</div>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <h2 class="text-sm font-bold text-gray-800">Absensi Hari Ini</h2>
        <a href="{{ route('admin.absensi.index') }}" class="text-xs text-pink-500 hover:text-pink-600 font-semibold transition-colors inline-flex items-center gap-1 group">
            Lihat semua
            <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="bg-gray-100 text-xs text-gray-600 uppercase">
                <th class="px-6 py-3.5 text-left font-semibold">Nama</th>
                <th class="px-6 py-3.5 text-left font-semibold hidden sm:table-cell">Jabatan</th>
                <th class="px-6 py-3.5 text-left font-semibold">Masuk</th>
                <th class="px-6 py-3.5 text-left font-semibold">Keluar</th>
                <th class="px-6 py-3.5 text-left font-semibold">Status</th>
            </tr></thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($absensiHariIni as $abs)
                <tr class="hover:bg-gray-50 transition-colors duration-200">
                    <td class="px-6 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-pink-200 to-pink-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <span class="text-[10px] font-bold text-pink-600">{{ strtoupper(substr($abs->karyawan->nama_lengkap, 0, 1)) }}</span>
                            </div>
                            <span class="font-semibold text-gray-800 text-[13px]">{{ $abs->karyawan->nama_lengkap }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-3.5 text-gray-500 text-[13px] hidden sm:table-cell">{{ ucfirst($abs->karyawan->jabatan) }}</td>
                    <td class="px-6 py-3.5 font-mono text-xs text-gray-800">{{ $abs->waktu_masuk?->format('H:i') ?? '-' }}</td>
                    <td class="px-6 py-3.5 font-mono text-xs text-gray-800">{{ $abs->waktu_keluar?->format('H:i') ?? '-' }}</td>
                    <td class="px-6 py-3.5">
                        @php $bc = match($abs->status) {
                            'hadir'=>'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/50','terlambat'=>'bg-amber-50 text-amber-700 ring-1 ring-amber-200/50',
                            'izin'=>'bg-blue-50 text-blue-700 ring-1 ring-blue-200/50','alpha'=>'bg-red-50 text-red-700 ring-1 ring-red-200/50',default=>'bg-gray-100 text-gray-600'
                        }; @endphp
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-lg {{ $bc }}">{{ ucfirst($abs->status) }}</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-16 text-center">
                    <div class="flex flex-col items-center gap-3">
                        <div class="w-14 h-14 bg-pink-50 rounded-2xl flex items-center justify-center">
                            <svg class="w-7 h-7 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <p class="text-sm text-gray-500 font-medium">Belum ada absensi hari ini</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection