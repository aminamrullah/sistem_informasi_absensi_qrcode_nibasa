<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nibasa Shibyan Daycare — Tempat Aman, Nyaman, dan Edukatif untuk Buah Hati Anda')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-800 antialiased selection:bg-pink-100 selection:text-pink-700" x-data="{ mobileNav: false }">

    {{-- Navbar --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-pink-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('logo.jpg') }}" alt="Nibasa Shibyan Daycare" class="w-10 h-10 rounded-xl object-cover shadow-md shadow-pink-500/20">
                <div>
                    <div class="font-extrabold text-sm sm:text-base text-gray-900 leading-tight">Nibasa Shibyan</div>
                    <div class="text-[10px] font-bold uppercase tracking-widest text-pink-600">Daycare &bull; CBD Ciledug</div>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-6 text-sm font-semibold text-gray-600">
                <a href="{{ route('home') }}#tentang" class="hover:text-pink-600 transition">Tentang Nibasa</a>
                <a href="{{ route('home') }}#fokus" class="hover:text-pink-600 transition">Fokus Program</a>
                <a href="{{ route('home') }}#biaya" class="hover:text-pink-600 transition">Biaya</a>
                <a href="{{ route('home') }}#jadwal" class="hover:text-pink-600 transition">Daily Activity</a>
                <a href="{{ route('home') }}#kontak" class="hover:text-pink-600 transition">Kontak & FAQ</a>
                <a href="{{ route('pendaftaran.cek') }}" class="hover:text-pink-600 transition">Cek Status</a>
            </nav>

            <div class="hidden lg:flex items-center gap-2.5">
                @auth
                    <a href="{{ auth()->user()->isOrangTua() ? route('orang-tua.dashboard') : (auth()->user()->isKaryawan() ? route('karyawan.dashboard') : route('admin.dashboard')) }}"
                        class="px-4 py-2 rounded-xl bg-pink-600 hover:bg-pink-700 text-white text-sm font-bold shadow-md shadow-pink-500/25 transition">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-sm font-bold text-pink-600 hover:bg-pink-50 transition">
                        Masuk Portal
                    </a>
                    <a href="{{ route('pendaftaran.create') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white text-sm font-bold shadow-md shadow-pink-500/25 transition">
                        Daftar Sekarang
                    </a>
                @endauth
            </div>

            <button @click="mobileNav = !mobileNav" class="lg:hidden p-2 rounded-xl text-gray-600 hover:bg-pink-50 hover:text-pink-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>

        {{-- Mobile Nav --}}
        <div x-show="mobileNav" x-cloak class="lg:hidden border-t border-pink-100 bg-white px-4 py-4 space-y-2">
            <a href="{{ route('home') }}#tentang" @click="mobileNav = false" class="block px-3 py-2 rounded-xl text-sm font-semibold text-gray-700 hover:bg-pink-50">Tentang Nibasa</a>
            <a href="{{ route('home') }}#fokus" @click="mobileNav = false" class="block px-3 py-2 rounded-xl text-sm font-semibold text-gray-700 hover:bg-pink-50">Fokus Program</a>
            <a href="{{ route('home') }}#biaya" @click="mobileNav = false" class="block px-3 py-2 rounded-xl text-sm font-semibold text-gray-700 hover:bg-pink-50">Rincian Biaya</a>
            <a href="{{ route('home') }}#jadwal" @click="mobileNav = false" class="block px-3 py-2 rounded-xl text-sm font-semibold text-gray-700 hover:bg-pink-50">Jadwal Daily Activity</a>
            <a href="{{ route('pendaftaran.cek') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold text-gray-700 hover:bg-pink-50">Cek Pendaftaran</a>
            <div class="pt-2 flex flex-col gap-2 border-t border-gray-100">
                <a href="{{ route('login') }}" class="text-center px-4 py-2.5 rounded-xl border border-pink-200 text-pink-600 font-bold text-sm">Masuk Portal</a>
                <a href="{{ route('pendaftaran.create') }}" class="text-center px-4 py-2.5 rounded-xl bg-pink-600 text-white font-bold text-sm">Daftar Anak Online</a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer id="kontak" class="bg-gray-900 text-gray-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="md:col-span-2">
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ asset('logo.jpg') }}" alt="Nibasa Shibyan" class="w-10 h-10 rounded-xl object-cover">
                    <div>
                        <div class="font-bold text-white text-base">Nibasa Shibyan Daycare</div>
                        <div class="text-xs text-pink-400">Prinsip Tempa, Asah, Asih, Asuh</div>
                    </div>
                </div>
                <p class="text-sm text-gray-400 leading-relaxed max-w-md mb-4">
                    Solusi aman &amp; edukatif untuk anak Anda saat Anda bekerja. Terintegrasi dengan Portal Orang Tua, Buku Penghubung Digital, Growth Tracker, dan kepatuhan UU PDP No. 27 Tahun 2022.
                </p>
                <div class="text-xs text-gray-400 space-y-1.5">
                    <div><strong class="text-white">Alamat:</strong> Kawasan CBD Ciledug Blok A5 No. 29-36, Jl. HOS Cokroaminoto, Karang Tengah, Tangerang &ndash; Banten 15157</div>
                    <div><strong class="text-white">WhatsApp:</strong> <a href="https://wa.me/628979888785" target="_blank" class="text-pink-400 hover:underline">0897-9888-785</a> &bull; <strong class="text-white">Instagram:</strong> @nibasa_shibyan</div>
                </div>
            </div>
            <div>
                <h4 class="font-bold text-white text-sm mb-3">Tautan Cepat</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('pendaftaran.create') }}" class="hover:text-pink-400 transition">Daftar Anak Online</a></li>
                    <li><a href="{{ route('pendaftaran.cek') }}" class="hover:text-pink-400 transition">Cek Status Pendaftaran</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-pink-400 transition">Portal Orang Tua &amp; Pengasuh</a></li>
                    <li><a href="https://nibasa.id/" target="_blank" class="hover:text-pink-400 transition">Website Profil (nibasa.id)</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-white text-sm mb-3">Kepatuhan &amp; Legal</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('privacy.policy') }}" class="hover:text-pink-400 transition">Kebijakan Privasi Data Anak (UU PDP)</a></li>
                    <li><a href="{{ route('terms') }}" class="hover:text-pink-400 transition">Syarat Ketentuan &amp; SLA Layanan</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-800 py-5 text-center text-xs text-gray-500">
            &copy; {{ date('Y') }} Nibasa Shibyan Daycare. All rights reserved.
        </div>
    </footer>

</body>
</html>
