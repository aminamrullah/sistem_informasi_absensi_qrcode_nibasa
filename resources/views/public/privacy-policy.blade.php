@extends('layouts.public')
@section('title', 'Kebijakan Privasi Data Anak (UU PDP) - Nibasa Shibyan Daycare')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-12">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-10 space-y-6">
        <div class="border-b border-gray-100 pb-5">
            <span class="text-xs font-bold uppercase tracking-widest text-pink-600">Kepatuhan UU PDP No. 27 Tahun 2022</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-1">Kebijakan Privasi & Perlindungan Data Pribadi Anak</h1>
            <p class="text-xs text-gray-500 mt-2">Pembaruan Terakhir: {{ now()->translatedFormat('d F Y') }}</p>
        </div>

        <section class="space-y-2 text-sm text-gray-700 leading-relaxed">
            <h2 class="text-base font-bold text-gray-900">1. Kategori Data Pribadi Spesifik Anak yang Dikumpulkan</h2>
            <p>Mengacu pada Pasal 4 dan Pasal 25 UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP), data anak termasuk kategori data pribadi yang membutuhkan persetujuan eksplisit dari Orang Tua atau Wali yang sah. Kami memproses:</p>
            <ul class="list-disc list-inside space-y-1 pl-2">
                <li><strong>Data Identitas:</strong> Nama lengkap anak, tanggal lahir, jenis kelamin, kecamatan domisili, serta identitas dan kontak darurat Orang Tua/Wali.</li>
                <li><strong>Data Pribadi Spesifik (Kesehatan & Biometrik):</strong> Catatan alergi makanan/obat, suhu tubuh harian, rekam tumbuh kembang (berat badan, tinggi badan, lingkar kepala), dan foto dokumentasi aktivitas.</li>
                <li><strong>Data Operasional:</strong> Jam kedatangan/penjemputan, identitas pengantar/penjemput, dan status pembayaran SPP.</li>
            </ul>
        </section>

        <section class="space-y-2 text-sm text-gray-700 leading-relaxed">
            <h2 class="text-base font-bold text-gray-900">2. Tujuan Pemrosesan & Pembatasan Akses</h2>
            <p>Seluruh data digunakan secara terbatas hanya untuk keselamatan pengasuhan, pemantauan nutrisi/tumbuh kembang, pelaporan harian melalui Portal Orang Tua, pengingat penjemputan/tagihan, serta audit internal daycare. Akses portal diisolasi berdasarkan kepemilikan akun orang tua sehingga orang tua satu tidak dapat melihat data anak lainnya.</p>
        </section>

        <section class="space-y-2 text-sm text-gray-700 leading-relaxed">
            <h2 class="text-base font-bold text-gray-900">3. Persetujuan Publikasi Foto/Video Kegiatan Anak</h2>
            <p>Publikasi foto kegiatan anak pada website atau materi promosi bersifat <strong>opsional</strong> dan hanya dilakukan apabila Orang Tua memberikan persetujuan tertulis (*opt-in consent*). Orang Tua berhak mencabut persetujuan ini kapan saja melalui menu Profil di Portal Orang Tua.</p>
        </section>

        <section class="space-y-2 text-sm text-gray-700 leading-relaxed">
            <h2 class="text-base font-bold text-gray-900">4. Keamanan Penyimpanan &amp; Kontak Pengendali Data</h2>
            <p>Bukti transaksi pembayaran dan dokumen sensitif disimpan pada direktori privat terproteksi otorisasi (*non-public storage*), seluruh kata sandi dienkripsi dengan Bcrypt, dan akses API dilindungi token terenkripsi SHA-256. Orang Tua berhak meminta pembaruan, salinan data, atau penghapusan data pribadi anak dengan menghubungi Nibasa Shibyan Daycare (Kawasan CBD Ciledug Blok A5 No. 29-36, Jl. HOS Cokroaminoto, Karang Tengah, Tangerang &ndash; Banten 15157 | WhatsApp: 0897-9888-785).</p>
        </section>
    </div>
</div>
@endsection

