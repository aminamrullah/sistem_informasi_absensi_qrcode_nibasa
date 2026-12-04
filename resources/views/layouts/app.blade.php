<!DOCTYPE html>
<html lang="id" x-data="appShell()" x-init="init()">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Absensi') - Nibasa Shibyan Daycare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- Select2 --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-white antialiased">

{{-- Mobile overlay --}}
@if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isPimpinan()))
<div x-show="sidebarOpen" x-cloak
    x-transition:enter="transition-opacity duration-300"
    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity duration-300"
    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
    @click="sidebarOpen = false"
    class="fixed inset-0 bg-black/40 backdrop-blur-sm z-30 lg:hidden"></div>
@endif

<div class="flex h-screen overflow-hidden">

    {{-- ---------------------------- SIDEBAR ---------------------------- --}}
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="{{ auth()->check() && (auth()->user()->isKaryawan() || auth()->user()->isOrangTua()) ? 'hidden lg:flex' : 'flex' }} fixed lg:static inset-y-0 left-0 z-40 w-64 -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-out
               bg-gradient-to-b from-pink-600 via-pink-700 to-pink-800 text-white flex-col shadow-2xl shadow-pink-900/30">

        {{-- Brand --}}
        <div class="h-16 flex items-center gap-3 px-5 border-b border-white/10 flex-shrink-0">
            <img src="{{ asset('logo.jpg') }}" alt="Nibasa Shibyan" class="w-9 h-9 rounded-xl flex-shrink-0 shadow-lg shadow-pink-900/20 object-cover">
            <div class="min-w-0">
                <div class="font-bold text-sm leading-tight truncate tracking-wide">Nibasa Shibyan</div>
                <div class="text-pink-200/70 text-[10px] uppercase tracking-widest font-semibold">Sistem Absensi</div>
            </div>
            <button @click="sidebarOpen = false" class="ml-auto lg:hidden text-pink-200 hover:text-white p-1 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Navigation --}}
        <nav id="sidebar-nav" class="flex-1 overflow-y-auto px-3 py-5 space-y-1">
            @if(auth()->user()->isAdmin() || auth()->user()->isPimpinan())
                @php
                    $isMasterDataActive = request()->routeIs('admin.pendaftaran.*')
                        || request()->routeIs('admin.anak.*')
                        || request()->routeIs('admin.karyawan.*');

                    $isPresensiGuruActive = request()->routeIs('admin.shift.*')
                        || request()->routeIs('admin.lokasi.*')
                        || request()->routeIs('admin.absensi.*')
                        || request()->routeIs('admin.lembur.*')
                        || request()->routeIs('admin.izin.*')
                        || request()->routeIs('admin.kinerja.*')
                        || request()->routeIs('admin.laporan.*');

                    $isPresensiSiswaActive = request()->routeIs('daycare.*')
                        || request()->routeIs('admin.tagihan.*')
                        || request()->routeIs('admin.notifikasi.*');
                @endphp

                <div class="text-pink-200/50 text-[10px] font-bold uppercase tracking-[0.15em] px-3 mb-2">
                    {{ auth()->user()->isPimpinan() ? 'Menu Eksekutif' : 'Menu Admin' }}
                </div>

                <a href="{{ route('admin.dashboard') }}"
                    class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>
                <a href="{{ route('karyawan.absensi.index') }}"
                    class="sidebar-link bg-white/10 text-white hover:bg-white/20 border border-white/20 font-semibold shadow-sm {{ request()->routeIs('karyawan.absensi.*') || request()->routeIs('admin.absensi.scan-mandiri') ? 'active' : '' }}">
                    <svg class="w-[18px] h-[18px] flex-shrink-0 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Scan QR
                    <span class="ml-auto bg-pink-500 text-[10px] font-bold px-2 py-0.5 rounded-full text-white animate-pulse">Scan</span>
                </a>

                {{-- Dropdown Master Data --}}
                <div class="pt-3 mt-3 border-t border-white/10" x-data="{ open: @json($isMasterDataActive) }">
                    <button type="button" @click="open = !open"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold tracking-wider text-pink-100/80 hover:text-white hover:bg-white/10 transition">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-pink-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Master Data
                        </span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open" x-cloak class="mt-1 space-y-1 pl-2">
                        <a href="{{ route('admin.pendaftaran.index') }}"
                            class="sidebar-link {{ request()->routeIs('admin.pendaftaran.*') ? 'active' : '' }}">
                            <svg class="w-[17px] h-[17px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Pendaftaran Siswa
                        </a>
                        <a href="{{ route('admin.anak.index') }}"
                            class="sidebar-link {{ request()->routeIs('admin.anak.*') ? 'active' : '' }}">
                            <svg class="w-[17px] h-[17px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            Data Siswa
                        </a>
                        <a href="{{ route('admin.karyawan.index') }}"
                            class="sidebar-link {{ request()->routeIs('admin.karyawan.*') ? 'active' : '' }}">
                            <svg class="w-[17px] h-[17px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Data Guru &amp; Staf
                        </a>
                    </div>
                </div>

                {{-- Dropdown Presensi Guru & Staf --}}
                <div class="pt-3 mt-3 border-t border-white/10" x-data="{ open: @json($isPresensiGuruActive) }">
                    <button type="button" @click="open = !open"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold tracking-wider text-pink-100/80 hover:text-white hover:bg-white/10 transition">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-pink-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Presensi Guru &amp; Staf
                        </span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open" x-cloak class="mt-1 space-y-1 pl-2">
                        <a href="{{ route('admin.shift.index') }}"
                            class="sidebar-link {{ request()->routeIs('admin.shift.*') ? 'active' : '' }}">
                            <svg class="w-[17px] h-[17px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Shift
                        </a>
                        <a href="{{ route('admin.lokasi.index') }}"
                            class="sidebar-link {{ request()->routeIs('admin.lokasi.*') ? 'active' : '' }}">
                            <svg class="w-[17px] h-[17px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            QR Code
                        </a>
                        <a href="{{ route('admin.absensi.index') }}"
                            class="sidebar-link {{ request()->routeIs('admin.absensi.*') ? 'active' : '' }}">
                            <svg class="w-[17px] h-[17px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                            Absensi
                        </a>
                        <a href="{{ route('admin.lembur.index') }}"
                            class="sidebar-link {{ request()->routeIs('admin.lembur.*') ? 'active' : '' }}">
                            <svg class="w-[17px] h-[17px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Lembur
                        </a>
                        <a href="{{ route('admin.izin.index') }}"
                            class="sidebar-link {{ request()->routeIs('admin.izin.*') ? 'active' : '' }}">
                            <svg class="w-[17px] h-[17px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Izin
                        </a>
                        <a href="{{ route('admin.kinerja.index') }}"
                            class="sidebar-link {{ request()->routeIs('admin.kinerja.*') ? 'active' : '' }}">
                            <svg class="w-[17px] h-[17px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                            Kinerja &amp; Ranking
                        </a>
                        <a href="{{ route('admin.laporan.index') }}"
                            class="sidebar-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                            <svg class="w-[17px] h-[17px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            Laporan
                        </a>
                    </div>
                </div>

                {{-- Dropdown Presensi Siswa --}}
                <div class="pt-2 mt-2 border-t border-white/10" x-data="{ open: @json($isPresensiSiswaActive) }">
                    <button type="button" @click="open = !open"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold tracking-wider text-pink-100/80 hover:text-white hover:bg-white/10 transition">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-pink-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            Presensi Siswa
                        </span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open" x-cloak class="mt-1 space-y-1 pl-2">
                        <a href="{{ route('daycare.presensi-anak.index') }}"
                            class="sidebar-link {{ request()->routeIs('daycare.presensi-anak.*') ? 'active' : '' }}">
                            <svg class="w-[17px] h-[17px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Presensi Siswa
                        </a>
                        <a href="{{ route('daycare.aktivitas-anak.index') }}"
                            class="sidebar-link {{ request()->routeIs('daycare.aktivitas-anak.*') ? 'active' : '' }}">
                            <svg class="w-[17px] h-[17px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            Buku Penghubung
                        </a>
                        <a href="{{ route('daycare.tumbuh-kembang.index') }}"
                            class="sidebar-link {{ request()->routeIs('daycare.tumbuh-kembang.*') ? 'active' : '' }}">
                            <svg class="w-[17px] h-[17px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            Growth Tracker
                        </a>
                        <a href="{{ route('admin.tagihan.index') }}"
                            class="sidebar-link {{ request()->routeIs('admin.tagihan.*') ? 'active' : '' }}">
                            <svg class="w-[17px] h-[17px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            Tagihan SPP
                        </a>
                        <a href="{{ route('admin.notifikasi.index') }}"
                            class="sidebar-link {{ request()->routeIs('admin.notifikasi.*') ? 'active' : '' }}">
                            <svg class="w-[17px] h-[17px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            Log Notifikasi
                        </a>
                    </div>
                </div>

            @elseif(auth()->user()->isOrangTua())
                <div class="text-pink-200/50 text-[10px] font-bold uppercase tracking-[0.15em] px-3 mb-3">Portal Orang Tua</div>
                <a href="{{ route('orang-tua.dashboard') }}"
                    class="sidebar-link {{ request()->routeIs('orang-tua.dashboard') ? 'active' : '' }}">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Beranda 
                </a>
                <a href="{{ route('orang-tua.aktivitas') }}"
                    class="sidebar-link {{ request()->routeIs('orang-tua.aktivitas*') ? 'active' : '' }}">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    Buku Penghubung
                </a>
                <a href="{{ route('orang-tua.tumbuh-kembang') }}"
                    class="sidebar-link {{ request()->routeIs('orang-tua.tumbuh-kembang*') ? 'active' : '' }}">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    Growth Tracker
                </a>
                <a href="{{ route('orang-tua.presensi') }}"
                    class="sidebar-link {{ request()->routeIs('orang-tua.presensi*') ? 'active' : '' }}">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Presensi 
                </a>
                <a href="{{ route('orang-tua.tagihan') }}"
                    class="sidebar-link {{ request()->routeIs('orang-tua.tagihan*') ? 'active' : '' }}">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Tagihan SPP
                </a>
                <div class="pt-4 mt-4 border-t border-white/10">
                    <a href="{{ route('orang-tua.profil') }}"
                        class="sidebar-link {{ request()->routeIs('orang-tua.profil*') ? 'active' : '' }}">
                        <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Profil &amp; Privasi UU PDP
                    </a>
                </div>

            @else
                <div class="text-pink-200/50 text-[10px] font-bold uppercase tracking-[0.15em] px-3 mb-3">Menu Presensi</div>

                <a href="{{ route('karyawan.dashboard') }}"
                    class="sidebar-link {{ request()->routeIs('karyawan.dashboard') ? 'active' : '' }}">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>
                <a href="{{ route('karyawan.absensi.index') }}"
                    class="sidebar-link bg-gradient-to-r from-pink-500/20 to-pink-500/10 text-white border border-pink-500/30 font-semibold shadow-sm {{ request()->routeIs('karyawan.absensi.*') ? 'active' : '' }}">
                    <svg class="w-[18px] h-[18px] flex-shrink-0 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Scan QR
                    <span class="ml-auto bg-pink-500 text-[10px] font-bold px-2 py-0.5 rounded-full text-white animate-pulse">Scan</span>
                </a>
                <a href="{{ route('karyawan.riwayat') }}"
                    class="sidebar-link {{ request()->routeIs('karyawan.riwayat') ? 'active' : '' }}">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Riwayat
                </a>
                <a href="{{ route('karyawan.lembur.index') }}"
                    class="sidebar-link {{ request()->routeIs('karyawan.lembur.*') ? 'active' : '' }}">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Lembur
                </a>
                <a href="{{ route('karyawan.izin.index') }}"
                    class="sidebar-link {{ request()->routeIs('karyawan.izin.*') ? 'active' : '' }}">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Izin &amp; Cuti
                </a>

                <div class="pt-5 mt-4 border-t border-white/10">
                    <div class="text-pink-200/50 text-[10px] font-bold uppercase tracking-[0.15em] px-3 mb-3">Pengasuhan Siswa</div>
                    <a href="{{ route('daycare.presensi-anak.index') }}"
                        class="sidebar-link {{ request()->routeIs('daycare.presensi-anak.*') ? 'active' : '' }}">
                        <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Presensi Anak
                    </a>
                    <a href="{{ route('daycare.aktivitas-anak.index') }}"
                        class="sidebar-link {{ request()->routeIs('daycare.aktivitas-anak.*') ? 'active' : '' }}">
                        <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        Buku Penghubung
                    </a>
                    <a href="{{ route('daycare.tumbuh-kembang.index') }}"
                        class="sidebar-link {{ request()->routeIs('daycare.tumbuh-kembang.*') ? 'active' : '' }}">
                        <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        Growth Tracker
                    </a>
                </div>

                <div class="pt-5 mt-4 border-t border-white/10">
                    <div class="text-pink-200/50 text-[10px] font-bold uppercase tracking-[0.15em] px-3 mb-3">Akun</div>
                    <a href="{{ route('karyawan.profil') }}"
                        class="sidebar-link {{ request()->routeIs('karyawan.profil*') || request()->routeIs('karyawan.ganti-password*') ? 'active' : '' }}">
                        <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Profil Saya
                    </a>
                </div>
            @endif
        </nav>
        <script>
            (function () {
                const nav = document.getElementById('sidebar-nav');
                if (!nav) return;

                const storageKey = 'nibasa_sidebar_scroll';
                const savedScroll = sessionStorage.getItem(storageKey);

                if (savedScroll !== null) {
                    nav.scrollTop = parseInt(savedScroll, 10) || 0;
                } else {
                    const activeItem = nav.querySelector('.sidebar-link.active');
                    if (activeItem) {
                        activeItem.scrollIntoView({ block: 'nearest' });
                    }
                }

                const saveScroll = () => sessionStorage.setItem(storageKey, String(nav.scrollTop));
                nav.addEventListener('scroll', saveScroll, { passive: true });
                nav.querySelectorAll('a.sidebar-link').forEach((link) => {
                    link.addEventListener('click', saveScroll);
                });
            })();
        </script>

        {{-- User & Logout --}}
        <div class="border-t border-white/10 p-3 flex-shrink-0">
            <div class="flex items-center gap-3 px-2 py-2.5">
                <a href="{{ auth()->user()->isKaryawan() ? route('karyawan.profil') : (auth()->user()->isOrangTua() ? route('orang-tua.profil') : '#') }}"
                    class="w-9 h-9 bg-white/20 backdrop-blur rounded-xl flex items-center justify-center flex-shrink-0 text-xs font-bold text-white ring-2 ring-white/20 overflow-hidden" title="Profil">
                    @if(auth()->user()->foto_url)
                        <img src="{{ auth()->user()->foto_url }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    @endif
                </a>
                <div class="min-w-0 flex-1">
                    <div class="text-sm font-semibold truncate text-white">{{ auth()->user()->name }}</div>
                    <div class="text-[10px] text-pink-200/60 capitalize font-medium">
                        {{ auth()->user()->isPimpinan() ? 'Kepala Sekolah (Pimpinan)' : auth()->user()->role }}
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar"
                        class="p-2 rounded-xl text-pink-200/60 hover:text-white hover:bg-white/10 transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ---------------------------- MAIN ---------------------------- --}}
    <div class="flex-1 flex flex-col overflow-hidden min-w-0">

        {{-- TOPBAR --}}
        <header class="h-14 sm:h-16 bg-white border-b border-gray-200 px-3 sm:px-4 lg:px-6 flex items-center gap-3 flex-shrink-0 sticky top-0 z-10">
            @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isPimpinan()))
            <button @click="sidebarOpen = true"
                aria-label="Buka Menu"
                class="lg:hidden p-2 rounded-xl hover:bg-pink-50 text-pink-600 active:scale-95 transition-all duration-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            @endif

            <div class="flex-1 min-w-0">
                <h1 class="text-sm sm:text-base font-bold text-gray-900 truncate">@yield('title', 'Dashboard')</h1>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
                <div id="jam-realtime"
                    class="font-mono text-xs text-pink-600 bg-pink-50 px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-lg hidden sm:block font-semibold"></div>
                <div class="hidden md:flex items-center gap-2 text-xs text-gray-500 bg-gray-50 px-3 py-1.5 rounded-lg font-medium">
                    <svg class="w-3.5 h-3.5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ now()->translatedFormat('d M Y') }}
                </div>
                @if(auth()->check())
                    <a href="{{ auth()->user()->isKaryawan() ? route('karyawan.profil') : (auth()->user()->isOrangTua() ? route('orang-tua.profil') : '#') }}"
                        class="w-8 h-8 rounded-full bg-gradient-to-tr from-pink-500 to-pink-600 text-white flex items-center justify-center text-xs font-bold ring-2 ring-pink-100 overflow-hidden shadow-sm hover:ring-pink-300 transition"
                        title="{{ auth()->user()->name }}">
                        @if(auth()->user()->foto_url)
                            <img src="{{ auth()->user()->foto_url }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        @endif
                    </a>

                    @if(auth()->check())
                        <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
                            @csrf
                            <button type="submit" title="Keluar dari Akun"
                                class="p-1.5 rounded-lg text-gray-400 hover:text-pink-600 hover:bg-pink-50 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </button>
                        </form>
                    @endif
                @endif
            </div>
        </header>

        {{-- PAGE CONTENT --}}
        <main class="flex-1 overflow-y-auto p-3 sm:p-4 lg:p-8 pb-24 lg:pb-8 bg-gray-50/50">
            @yield('content')
        </main>

        @if(auth()->check())
            {{-- Mobile Bottom Navigation --}}
            <nav class="lg:hidden fixed bottom-0 inset-x-0 bg-white/95 backdrop-blur-md border-t border-gray-200 z-30 px-3 py-1.5 flex items-center justify-around shadow-lg">
                @if(auth()->user()->isAdmin() || auth()->user()->isPimpinan())
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex flex-col items-center gap-0.5 text-[10px] font-medium {{ request()->routeIs('admin.dashboard') ? 'text-pink-600 font-bold' : 'text-gray-500' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Beranda
                    </a>
                    <a href="{{ route('admin.absensi.index') }}"
                        class="flex flex-col items-center gap-0.5 text-[10px] font-medium {{ request()->routeIs('admin.absensi.*') ? 'text-pink-600 font-bold' : 'text-gray-500' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        Monitoring
                    </a>
                    <a href="{{ route('karyawan.absensi.index') }}" class="relative -top-4 flex flex-col items-center group">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-pink-600 to-pink-500 text-white p-2.5 shadow-lg shadow-pink-500/40 ring-4 ring-white flex items-center justify-center group-hover:scale-105 active:scale-95 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <span class="text-[10px] font-bold text-pink-600 mt-0.5">Scan QR</span>
                    </a>

                    <a href="{{ route('admin.kinerja.index') }}"
                        class="flex flex-col items-center gap-0.5 text-[10px] font-medium {{ request()->routeIs('admin.kinerja.*') ? 'text-pink-600 font-bold' : 'text-gray-500' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                        Kinerja
                    </a>
                    <a href="{{ route('admin.laporan.index') }}"
                        class="flex flex-col items-center gap-0.5 text-[10px] font-medium {{ request()->routeIs('admin.laporan.*') ? 'text-pink-600 font-bold' : 'text-gray-500' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Laporan
                    </a>
                @elseif(auth()->user()->isOrangTua())
                    <a href="{{ route('orang-tua.dashboard') }}"
                        class="flex flex-col items-center gap-0.5 text-[10px] font-medium {{ request()->routeIs('orang-tua.dashboard') ? 'text-pink-600 font-bold' : 'text-gray-500' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Beranda
                    </a>
                    <a href="{{ route('orang-tua.aktivitas') }}"
                        class="flex flex-col items-center gap-0.5 text-[10px] font-medium {{ request()->routeIs('orang-tua.aktivitas*') ? 'text-pink-600 font-bold' : 'text-gray-500' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        Aktivitas
                    </a>
                    <a href="{{ route('orang-tua.tumbuh-kembang') }}"
                        class="flex flex-col items-center gap-0.5 text-[10px] font-medium {{ request()->routeIs('orang-tua.tumbuh-kembang*') ? 'text-pink-600 font-bold' : 'text-gray-500' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        Tumbuh
                    </a>
                    <a href="{{ route('orang-tua.tagihan') }}"
                        class="flex flex-col items-center gap-0.5 text-[10px] font-medium {{ request()->routeIs('orang-tua.tagihan*') ? 'text-pink-600 font-bold' : 'text-gray-500' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Tagihan
                    </a>
                    <a href="{{ route('orang-tua.profil') }}"
                        class="flex flex-col items-center gap-0.5 text-[10px] font-medium {{ request()->routeIs('orang-tua.profil*') ? 'text-pink-600 font-bold' : 'text-gray-500' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Profil
                    </a>
                @else
                    <a href="{{ route('karyawan.dashboard') }}"
                        class="flex flex-col items-center gap-0.5 text-[10px] font-medium {{ request()->routeIs('karyawan.dashboard') ? 'text-pink-600 font-bold' : 'text-gray-500' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Beranda
                    </a>
                    <a href="{{ route('karyawan.riwayat') }}"
                        class="flex flex-col items-center gap-0.5 text-[10px] font-medium {{ request()->routeIs('karyawan.riwayat') ? 'text-pink-600 font-bold' : 'text-gray-500' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        Riwayat
                    </a>
                    <a href="{{ route('karyawan.absensi.index') }}" class="relative -top-4 flex flex-col items-center group">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-pink-600 to-pink-500 text-white p-2.5 shadow-lg shadow-pink-500/40 ring-4 ring-white flex items-center justify-center group-hover:scale-105 active:scale-95 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <span class="text-[10px] font-bold text-pink-600 mt-0.5">Scan QR</span>
                    </a>
                    <a href="{{ route('karyawan.lembur.index') }}"
                        class="flex flex-col items-center gap-0.5 text-[10px] font-medium {{ request()->routeIs('karyawan.lembur.*') ? 'text-pink-600 font-bold' : 'text-gray-500' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Lembur
                    </a>
                    <a href="{{ route('karyawan.izin.index') }}"
                        class="flex flex-col items-center gap-0.5 text-[10px] font-medium {{ request()->routeIs('karyawan.izin.*') ? 'text-pink-600 font-bold' : 'text-gray-500' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Izin
                    </a>
                @endif
            </nav>
        @endif
    </div>
</div>

<script>
function appShell() {
    return {
        sidebarOpen: false,
        init() {
            this.$watch('sidebarOpen', val => {
                document.body.style.overflow = val ? 'hidden' : '';
            });
        }
    }
}
function updateJam() {
    const el = document.getElementById('jam-realtime');
    if (el) el.textContent = new Date().toLocaleTimeString('id-ID', {hour:'2-digit',minute:'2-digit',second:'2-digit'});
}
updateJam(); setInterval(updateJam, 1000);

// ----------- SweetAlert2 Flash Messages -----------
document.addEventListener('DOMContentLoaded', function() {
    @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: @json(session('success')),
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        customClass: { popup: 'swal-toast' }
    });
    @endif

    @if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: @json(session('error')),
        confirmButtonColor: '#ec4899',
        customClass: { popup: 'swal-modal' }
    });
    @endif

    @if($errors->any())
    Swal.fire({
        icon: 'warning',
        title: 'Validasi Gagal',
        html: `<ul style="text-align:left;margin:0;padding-left:1.2em;color:#374151;">
            @foreach($errors->all() as $e)
            <li style="margin-bottom:4px;font-size:14px;">{{ $e }}</li>
            @endforeach
        </ul>`,
        confirmButtonColor: '#ec4899',
        customClass: { popup: 'swal-modal' }
    });
    @endif
});

// ----------- Global Confirm Delete -----------
function confirmDelete(formEl, nama) {
    Swal.fire({
        title: 'Hapus Data?',
        html: `Data <strong>${nama}</strong> akan dihapus permanen.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) formEl.submit();
    });
    return false;
}
</script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (window.jQuery && jQuery.fn.select2) {
        jQuery('.select2-search').each(function() {
            const $el = jQuery(this);
            $el.select2({
                width: '100%',
                placeholder: $el.data('placeholder') || 'Cari & pilih data...',
                allowClear: Boolean($el.data('allow-clear')),
                language: {
                    noResults: () => 'Data tidak ditemukan',
                    searching: () => 'Mencari...'
                }
            });

            if ($el.attr('onchange')) {
                $el.on('change', function() {
                    if (this.form) this.form.submit();
                });
            }
        });
    }
});
</script>
@stack('scripts')
</body>
</html>