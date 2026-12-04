@extends('layouts.public')
@section('title', 'Nibasa Shibyan Daycare — Tempat Aman, Nyaman, dan Edukatif untuk Buah Hati Anda')

@section('content')
{{-- Hero (Selaras dengan nibasa.id) --}}
<section class="relative min-h-[540px] flex items-center justify-center overflow-hidden bg-gray-900">
    <img src="{{ asset('pexels-photo-1001914.jpeg') }}" alt="Nibasa Shibyan Daycare"
        class="absolute inset-0 w-full h-full object-cover object-center">
    <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/55 to-black/70"></div>

    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center text-white">
        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-sm border border-white/25 text-white text-xs font-semibold tracking-wide mb-5">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            CBD Ciledug, Karang Tengah, Tangerang &bull; Usia 3 Bulan &ndash; 6 Tahun
        </span>
        <h1 class="text-3xl sm:text-5xl font-extrabold leading-tight tracking-tight">
            Tempat Aman, Nyaman, dan Edukatif untuk Buah Hati Anda
        </h1>
        <p class="mt-5 text-base sm:text-lg text-white/90 leading-relaxed max-w-3xl mx-auto">
            Kami memahami betapa pentingnya kepercayaan dalam memilih tempat penitipan anak. Di <strong>Nibasa</strong>, kami hadir untuk menjadi perpanjangan tangan Anda dalam merawat, mendampingi, dan mendidik si kecil selama Anda beraktivitas.
        </p>
        <div class="mt-8 flex flex-wrap items-center justify-center gap-3.5">
            <a href="{{ route('pendaftaran.create') }}"
                class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-sm shadow-xl shadow-emerald-900/30 transition transform hover:-translate-y-0.5">
                Daftar Sekarang
            </a>
            <a href="{{ route('login') }}"
                class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-white/15 hover:bg-white/25 backdrop-blur-sm border border-white/30 text-white font-bold text-sm transition">
                Masuk Portal
            </a>
            <a href="https://wa.me/628979888785" target="_blank"
                class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-pink-600/90 hover:bg-pink-600 text-white font-bold text-sm shadow-lg transition">
                WhatsApp 0897-9888-785
            </a>
        </div>
    </div>
</section>

{{-- 3 Keunggulan Utama & Statistik --}}
<section class="py-12 bg-white border-b border-pink-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white rounded-2xl p-5 border border-pink-100 shadow-sm flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-pink-600 text-white font-extrabold flex items-center justify-center flex-shrink-0">01</div>
                <div>
                    <h3 class="font-bold text-gray-900 text-base">Lingkungan Aman dan Nyaman</h3>
                    <p class="text-sm text-gray-600 mt-1">Ruangan bersih, aman, dan ramah anak dengan pengawasan CCTV serta staf terlatih di kawasan CBD Ciledug.</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-pink-100 shadow-sm flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-pink-600 text-white font-extrabold flex items-center justify-center flex-shrink-0">02</div>
                <div>
                    <h3 class="font-bold text-gray-900 text-base">Pendekatan Edukatif &amp; Bermain Aktif</h3>
                    <p class="text-sm text-gray-600 mt-1">Kurikulum pengembangan karakter Islami (pengenalan tauhid, tahsin, tahfizh) dan stimulasi bermain bermakna.</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-pink-100 shadow-sm flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-pink-600 text-white font-extrabold flex items-center justify-center flex-shrink-0">03</div>
                <div>
                    <h3 class="font-bold text-gray-900 text-base">Tenaga Pengasuh Profesional &amp; Berpengalaman</h3>
                    <p class="text-sm text-gray-600 mt-1">Pengasuh dengan pelatihan khusus, penuh kasih sayang, dan melaporkan aktivitas harian langsung ke Portal Orang Tua.</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4 pt-6 border-t border-pink-100 text-center">
            <div>
                <div class="text-2xl font-extrabold text-gray-900">{{ max($jumlahAnakAktif, 15) }}+</div>
                <div class="text-xs text-gray-500 font-medium mt-0.5">Anak Didik Aktif</div>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-gray-900">{{ max($jumlahPengasuh, 4) }}+</div>
                <div class="text-xs text-gray-500 font-medium mt-0.5">Pendidik &amp; Pengasuh Terlatih</div>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-pink-600">CCTV + UU PDP</div>
                <div class="text-xs text-gray-500 font-medium mt-0.5">Keamanan Fisik &amp; Data Anak</div>
            </div>
        </div>
    </div>
</section>

{{-- Tentang & Fokus Program Usia --}}
<section id="tentang" class="py-14 bg-gray-50/70">
    <div id="fokus" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="text-xs font-bold uppercase tracking-widest text-pink-600">Tentang Nibasa Shibyan Daycare</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-1">Solusi Aman &amp; Edukatif untuk Anak Anda Saat Anda Bekerja</h2>
            <p class="mt-3 text-sm sm:text-base text-gray-600">
                Berbeda dari pengasuhan tradisional, Nibasa Shibyan Daycare menyediakan program pendidikan dini terstruktur untuk mendukung tumbuh kembang anak secara fisik, psikis, maupun perilaku sesuai kelompok usia.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl p-6 border border-pink-100 shadow-sm">
                <div class="inline-block px-3 py-1 rounded-full bg-pink-50 text-pink-700 text-xs font-bold mb-3">Bayi (3 Bulan &ndash; 1 Tahun)</div>
                <h3 class="font-bold text-gray-900 text-lg mb-2">Stimulasi Awal Tumbuh Kembang Optimal</h3>
                <ul class="text-sm text-gray-600 space-y-2 list-disc list-inside">
                    <li>Interaksi berbicara, bermain, dan membaca buku.</li>
                    <li><strong>3 bulan:</strong> <em>tummy time</em>, mainan berbunyi &amp; warna terang.</li>
                    <li><strong>1 tahun:</strong> bernyanyi, mainan edukatif, bermain di taman, melatih respon sederhana.</li>
                </ul>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-pink-100 shadow-sm">
                <div class="inline-block px-3 py-1 rounded-full bg-pink-50 text-pink-700 text-xs font-bold mb-3">Usia 2 &ndash; 4 Tahun</div>
                <h3 class="font-bold text-gray-900 text-lg mb-2">Kembangkan Motorik &amp; Kemandirian Dasar</h3>
                <ul class="text-sm text-gray-600 space-y-2 list-disc list-inside">
                    <li>Aktivitas fisik: coret-coret, berlari, dan melompat.</li>
                    <li>Kemandirian praktis: <em>toilet training</em>, berpakaian sendiri, menyapu ringan.</li>
                    <li>Bermain peran &amp; mengelola emosi melalui permainan.</li>
                </ul>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-pink-100 shadow-sm">
                <div class="inline-block px-3 py-1 rounded-full bg-pink-50 text-pink-700 text-xs font-bold mb-3">Usia 4 &ndash; 6 Tahun</div>
                <h3 class="font-bold text-gray-900 text-lg mb-2">Siap Masuk Sekolah dengan Program Terarah</h3>
                <ul class="text-sm text-gray-600 space-y-2 list-disc list-inside">
                    <li>Aktivitas sesuai kurikulum Play Group &amp; TK.</li>
                    <li>Latihan kognitif, sosial, serta pembiasaan belajar mandiri.</li>
                    <li>Persiapan menyeluruh menuju jenjang Sekolah Dasar.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- Rincian Biaya Resmi Nibasa --}}
<section id="biaya" class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-xs font-bold uppercase tracking-widest text-pink-600">Investasi Pendidikan &amp; Pengasuhan</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-1">Rincian Biaya Nibasa Shibyan Daycare</h2>
            <p class="mt-2 text-sm text-gray-600">Formulir Pendaftaran: <s class="text-gray-400">Rp 300.000</s> <strong class="text-pink-600">Rp 200.000</strong> &bull; Uang Pangkal: <s class="text-gray-400">Rp 2.500.000</s> <strong class="text-pink-600">Rp 2.000.000</strong></p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Full Day --}}
            <div class="bg-gradient-to-b from-pink-600 to-pink-700 text-white rounded-2xl p-6 shadow-xl shadow-pink-500/20 flex flex-col">
                <span class="self-start px-3 py-1 rounded-full bg-white/20 text-[11px] font-bold mb-2">Terlengkap</span>
                <h3 class="text-xl font-extrabold">Full Day (07.00 &ndash; 17.00 WIB)</h3>
                <p class="text-xs text-pink-100 mt-1 mb-4">Biaya Bulanan Sesuai Usia Anak</p>
                <div class="space-y-2.5 text-sm bg-white/10 rounded-xl p-4 flex-1">
                    <div class="flex justify-between"><span>3 bulan &ndash; 1 tahun</span><strong><s class="text-pink-200/70 font-normal">2,5jt</s> Rp 2.000.000</strong></div>
                    <div class="flex justify-between"><span>2 &ndash; 4 tahun</span><strong><s class="text-pink-200/70 font-normal">2,5jt</s> Rp 1.500.000</strong></div>
                    <div class="flex justify-between"><span>4 &ndash; 6 tahun</span><strong><s class="text-pink-200/70 font-normal">2,0jt</s> Rp 1.500.000</strong></div>
                    <div class="flex justify-between"><span>6 &ndash; 7 tahun</span><strong><s class="text-pink-200/70 font-normal">2,0jt</s> Rp 1.200.000</strong></div>
                </div>
                <a href="{{ route('pendaftaran.create') }}?paket=fullday" class="mt-5 text-center py-2.5 rounded-xl bg-white text-pink-600 font-bold text-sm hover:bg-pink-50 transition">Daftar Paket Full Day</a>
            </div>

            {{-- Half Day --}}
            <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm flex flex-col">
                <span class="self-start px-3 py-1 rounded-full bg-pink-50 text-pink-700 text-[11px] font-bold mb-2">Fleksibel 5 Jam</span>
                <h3 class="text-xl font-extrabold text-gray-900">Half Day (5 Jam / Hari)</h3>
                <p class="text-xs text-gray-500 mt-1 mb-4">Biaya Bulanan Sesuai Usia Anak</p>
                <div class="space-y-2.5 text-sm bg-gray-50 rounded-xl p-4 flex-1 text-gray-700">
                    <div class="flex justify-between"><span>3 bulan &ndash; 1 tahun</span><strong><s class="text-gray-400 font-normal">2,0jt</s> Rp 1.200.000</strong></div>
                    <div class="flex justify-between"><span>2 &ndash; 4 tahun</span><strong><s class="text-gray-400 font-normal">2,0jt</s> Rp 1.200.000</strong></div>
                    <div class="flex justify-between"><span>4 &ndash; 6 tahun</span><strong><s class="text-gray-400 font-normal">1,5jt</s> Rp 900.000</strong></div>
                    <div class="flex justify-between"><span>6 &ndash; 7 tahun</span><strong><s class="text-gray-400 font-normal">1,2jt</s> Rp 900.000</strong></div>
                </div>
                <a href="{{ route('pendaftaran.create') }}?paket=halfday" class="mt-5 text-center py-2.5 rounded-xl border border-pink-200 text-pink-600 font-bold text-sm hover:bg-pink-50 transition">Daftar Paket Half Day</a>
            </div>

            {{-- Harian / Insidental --}}
            <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm flex flex-col">
                <span class="self-start px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-[11px] font-bold mb-2">Harian / Reguler</span>
                <h3 class="text-xl font-extrabold text-gray-900">Paket Harian (Insidental)</h3>
                <p class="text-xs text-gray-500 mt-1 mb-4">Tarif Per Hari Kedatangan</p>
                <div class="space-y-2.5 text-sm bg-gray-50 rounded-xl p-4 flex-1 text-gray-700">
                    <div class="flex justify-between"><span>3 bulan &ndash; 1 tahun</span><strong><s class="text-gray-400 font-normal">300rb</s> Rp 200.000</strong></div>
                    <div class="flex justify-between"><span>2 &ndash; 4 tahun</span><strong><s class="text-gray-400 font-normal">300rb</s> Rp 200.000</strong></div>
                    <div class="flex justify-between"><span>4 &ndash; 6 tahun</span><strong><s class="text-gray-400 font-normal">200rb</s> Rp 150.000</strong></div>
                    <div class="flex justify-between"><span>6 &ndash; 7 tahun</span><strong><s class="text-gray-400 font-normal">200rb</s> Rp 150.000</strong></div>
                </div>
                <a href="{{ route('pendaftaran.create') }}?paket=reguler" class="mt-5 text-center py-2.5 rounded-xl border border-pink-200 text-pink-600 font-bold text-sm hover:bg-pink-50 transition">Daftar Paket Reguler/Harian</a>
            </div>
        </div>
    </div>
</section>

{{-- Jadwal Kegiatan Harian (Daily Activity) --}}
<section id="jadwal" class="py-16 bg-pink-50/50" x-data="{ tab: 'fullday' }">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <span class="text-xs font-bold uppercase tracking-widest text-pink-600">Daily Activity</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-1">Jadwal Kegiatan Harian Nibasa</h2>
            <div class="mt-5 inline-flex p-1 bg-white rounded-2xl border border-pink-100 shadow-sm">
                <button @click="tab = 'fullday'" :class="tab === 'fullday' ? 'bg-pink-600 text-white shadow' : 'text-gray-600 hover:text-pink-600'" class="px-5 py-2 rounded-xl text-sm font-bold transition">
                    Jadwal Full Day (07.00 &ndash; 16.30)
                </button>
                <button @click="tab = 'halfday'" :class="tab === 'halfday' ? 'bg-pink-600 text-white shadow' : 'text-gray-600 hover:text-pink-600'" class="px-5 py-2 rounded-xl text-sm font-bold transition">
                    Jadwal Half Day (11.00 &ndash; 16.30)
                </button>
            </div>
        </div>

        <div x-show="tab === 'fullday'" class="bg-white rounded-2xl border border-pink-100 shadow-sm overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-pink-600 text-white text-xs uppercase">
                    <tr><th class="px-5 py-3.5 w-44">Jam</th><th class="px-5 py-3.5">Kegiatan Terstruktur</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach([
                        ['07.00&ndash;08.00 WIB', 'Kedatangan dan sarapan pagi'],
                        ['08.00&ndash;08.45 WIB', 'Jurnal pagi &amp; stimulasi bermain bermakna'],
                        ['08.45&ndash;09.05 WIB', 'Circle time dan pengenalan tauhid'],
                        ['09.05&ndash;09.30 WIB', 'Grossmotor, berjemur &amp; toilet training'],
                        ['09.30&ndash;10.00 WIB', 'Snack Time'],
                        ['10.00&ndash;10.30 WIB', 'Sholat Dhuha, Tahsin dan Tahfizh'],
                        ['10.30&ndash;11.00 WIB', 'Story telling'],
                        ['11.00&ndash;11.30 WIB', 'Kreativitas (Baby Class)'],
                        ['11.30&ndash;12.15 WIB', 'Pendidikan keluarga makan'],
                        ['12.15&ndash;12.30 WIB', 'Sholat Zuhur berjamaah'],
                        ['12.30&ndash;13.00 WIB', 'Persiapan tidur siang'],
                        ['13.00&ndash;15.00 WIB', 'Tidur siang'],
                        ['15.00&ndash;15.30 WIB', 'Persiapan mandi dan sholat Ashar'],
                        ['15.30&ndash;16.00 WIB', 'Sholat Ashar berjamaah'],
                        ['16.00&ndash;16.30 WIB', 'Closing &amp; recalling kegiatan'],
                    ] as [$jam, $keg])
                    <tr class="hover:bg-pink-50/40"><td class="px-5 py-2.5 font-mono text-xs font-bold text-pink-600">{!! $jam !!}</td><td class="px-5 py-2.5 text-gray-700">{!! $keg !!}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div x-show="tab === 'halfday'" x-cloak class="bg-white rounded-2xl border border-pink-100 shadow-sm overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-pink-600 text-white text-xs uppercase">
                    <tr><th class="px-5 py-3.5 w-44">Waktu</th><th class="px-5 py-3.5">Aktivitas</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach([
                        ['11.00 &ndash; 11.15 WIB', 'Bermain Bebas'],
                        ['11.15 &ndash; 11.30 WIB', 'Persiapan Makan Siang (Cuci kaki dan tangan, Toilet Training)'],
                        ['11.30 &ndash; 12.00 WIB', 'Makan Siang'],
                        ['12.00 &ndash; 12.15 WIB', 'Sholat Dzuhur Berjama&#39;ah'],
                        ['12.15 &ndash; 12.30 WIB', 'Transisi (Toilet Training, Bersihkan badan dan ganti baju)'],
                        ['12.30 &ndash; 12.45 WIB', 'Membaca buku cerita'],
                        ['12.45 &ndash; 14.30 WIB', 'Tidur Siang'],
                        ['14.30 &ndash; 15.00 WIB', 'Mandi Sore'],
                        ['15.00 &ndash; 15.30 WIB', 'Sholat Ashar Berjamaah'],
                        ['15.30 &ndash; 16.00 WIB', 'Tahsin dan Tahfizh'],
                        ['16.00 &ndash; 16.30 WIB', 'Closing, pulang'],
                    ] as [$jam, $keg])
                    <tr class="hover:bg-pink-50/40"><td class="px-5 py-2.5 font-mono text-xs font-bold text-pink-600">{!! $jam !!}</td><td class="px-5 py-2.5 text-gray-700">{!! $keg !!}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

{{-- FAQ Resmi --}}
<section class="py-14">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-extrabold text-gray-900">Pertanyaan Umum Orang Tua (FAQ)</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <h3 class="font-bold text-gray-900">Apa yang membedakan Nibasa Shibyan?</h3>
                <p class="text-gray-600 mt-1.5">Kami menawarkan kurikulum pengembangan karakter yang menyenangkan, pengenalan tauhid, tahsin/tahfizh, serta pemantauan digital melalui Portal Orang Tua.</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <h3 class="font-bold text-gray-900">Siapa yang mengajar di Nibasa Shibyan?</h3>
                <p class="text-gray-600 mt-1.5">Tim kami terdiri dari pendidik dan pengasuh berpengalaman dengan pelatihan khusus yang berdedikasi mendukung perkembangan setiap anak.</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <h3 class="font-bold text-gray-900">Berapa rentang usia anak yang diterima?</h3>
                <p class="text-gray-600 mt-1.5">Kami menerima anak usia mulai dari 3 bulan (kelas bayi) hingga 6/7 tahun untuk program penitipan Full Day, Half Day, maupun Harian.</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <h3 class="font-bold text-gray-900">Bagaimana cara mendaftar?</h3>
                <p class="text-gray-600 mt-1.5">Isi formulir pendaftaran online langsung di website ini atau hubungi WhatsApp resmi kami di <strong>0897-9888-785</strong>.</p>
            </div>
        </div>
    </div>
</section>
@endsection
