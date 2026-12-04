@extends('layouts.public')
@section('title', 'Pendaftaran Anak Online - Nibasa Shibyan Daycare')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-12">
    <div class="text-center mb-8">
        <!-- <span class="inline-block px-3 py-1 rounded-full bg-pink-100 text-pink-700 text-xs font-bold uppercase tracking-wider mb-3">Formulir Pendaftaran Online</span> -->
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Pendaftaran Peserta Didik Baru</h1>
        <p class="text-sm text-gray-600 mt-2">Lengkapi data orang tua dan calon anak didik di bawah ini untuk aktivasi Portal Orang Tua &amp; Presensi QR.</p>
        <p class="text-xs text-gray-500 mt-1">
            Alternatif formulir resmi eksternal:
            <a href="https://docs.google.com/forms/d/e/1FAIpQLScz5EPUgp_jXDObXP9d_RnbbBnET1r6J8d4P5gWl5ga-uJo3Q/viewform" target="_blank" rel="noopener noreferrer" class="text-pink-600 font-semibold hover:underline">
                Google Form Resmi Nibasa Shibyan &rarr;
            </a>
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 rounded-2xl p-4 text-sm text-red-700">
            <div class="font-bold mb-1">Mohon periksa kembali isian formulir:</div>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('pendaftaran.store') }}" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8 space-y-8">
        @csrf

        {{-- Data Orang Tua --}}
        <div>
            <h2 class="text-base font-bold text-gray-900 pb-2 border-b border-gray-100 mb-4">1. Data Orang Tua / Wali</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap Orang Tua/Wali *</label>
                    <input type="text" name="nama_orang_tua" value="{{ old('nama_orang_tua') }}" required
                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Hubungan dengan Anak *</label>
                    <select name="hubungan" required class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 outline-none">
                        <option value="ibu" @selected(old('hubungan') === 'ibu')>Ibu Kandung</option>
                        <option value="ayah" @selected(old('hubungan') === 'ayah')>Ayah Kandung</option>
                        <option value="wali" @selected(old('hubungan') === 'wali')>Wali Resmi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Email Aktif (Untuk Login Portal) *</label>
                    <input type="email" name="email_orang_tua" value="{{ old('email_orang_tua') }}" required
                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Nomor WhatsApp Aktif *</label>
                    <input type="text" name="no_hp_orang_tua" value="{{ old('no_hp_orang_tua') }}" placeholder="08xxxxxxxxxx" required
                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Kecamatan Domisili *</label>
                    <input type="text" name="domisili_kecamatan" value="{{ old('domisili_kecamatan') }}" placeholder="Contoh: Karang Tengah / Ciledug / Larangan" required
                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Lengkap *</label>
                    <textarea name="alamat" rows="2" required class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 outline-none">{{ old('alamat') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Data Anak --}}
        <div>
            <h2 class="text-base font-bold text-gray-900 pb-2 border-b border-gray-100 mb-4">2. Data Calon Anak Didik</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap Anak *</label>
                    <input type="text" name="nama_anak" value="{{ old('nama_anak') }}" required
                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" required class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 outline-none">
                        <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                        <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Tanggal Lahir Anak *</label>
                    <input type="date" name="tanggal_lahir_anak" value="{{ old('tanggal_lahir_anak') }}" required
                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Pilihan Paket Layanan *</label>
                    @php $paketDipilih = old('paket_layanan', request('paket', 'fullday')); @endphp
                    <select name="paket_layanan" required class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 outline-none">
                        <option value="fullday" @selected($paketDipilih === 'fullday')>Full Day 07.00-17.00 (Rp 1,2jt - 2,0jt/bln sesuai usia)</option>
                        <option value="halfday" @selected($paketDipilih === 'halfday')>Half Day 5 Jam (Rp 900rb - 1,2jt/bln sesuai usia)</option>
                        <option value="reguler" @selected($paketDipilih === 'reguler')>Reguler / Harian (Rp 150rb - 200rb/hari)</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Alergi / Riwayat Medis Khusus Anak (Opsional)</label>
                    <textarea name="alergi_catatan_medis" rows="2" placeholder="Contoh: Alergi susu sapi, riwayat asma ringan, dll."
                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 outline-none">{{ old('alergi_catatan_medis') }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Catatan Tambahan untuk Pengasuh (Opsional)</label>
                    <textarea name="catatan_tambahan" rows="2"
                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 outline-none">{{ old('catatan_tambahan') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Persetujuan UU PDP --}}
        <div class="bg-pink-50/70 border border-pink-200 rounded-2xl p-5 space-y-3">
            <h2 class="text-sm font-bold text-pink-900">3. Persetujuan Perlindungan Data Pribadi Anak (UU PDP No. 27 Tahun 2022)</h2>
            <label class="flex items-start gap-3 cursor-pointer text-xs sm:text-sm text-gray-700">
                <input type="checkbox" name="consent_privasi_uupdp" value="1" @checked(old('consent_privasi_uupdp')) required
                    class="mt-1 w-4 h-4 rounded border-gray-300 text-pink-600 focus:ring-pink-500">
                <span>
                    <strong>(Wajib)</strong> Saya selaku Orang Tua/Wali yang sah menyetujui pemrosesan data identitas dan data kesehatan/tumbuh kembang anak untuk keperluan layanan pengasuhan di Nibasa Shibyan Daycare sesuai <a href="{{ route('privacy.policy') }}" target="_blank" class="text-pink-600 underline font-semibold">Kebijakan Privasi Data Anak</a> dan <a href="{{ route('terms') }}" target="_blank" class="text-pink-600 underline font-semibold">Syarat Ketentuan</a>.
                </span>
            </label>
            <label class="flex items-start gap-3 cursor-pointer text-xs sm:text-sm text-gray-700">
                <input type="checkbox" name="consent_foto_publikasi" value="1" @checked(old('consent_foto_publikasi'))
                    class="mt-1 w-4 h-4 rounded border-gray-300 text-pink-600 focus:ring-pink-500">
                <span>
                    <strong>(Opsional)</strong> Saya mengizinkan dokumentasi foto/video kegiatan belajar anak saya dipublikasikan pada media resmi Nibasa Shibyan Daycare (dapat dicabut sewaktu-waktu melalui Portal Orang Tua).
                </span>
            </label>
        </div>

        <button type="submit"
            class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white font-bold text-sm shadow-lg shadow-pink-500/25 transition">
            Kirim Formulir Pendaftaran
        </button>
    </form>
</div>
@endsection

