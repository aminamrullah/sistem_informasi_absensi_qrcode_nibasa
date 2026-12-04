@extends('layouts.app')
@section('title', 'Kartu QR Anak — ' . $anak->nama_lengkap)

@section('content')
<div class="max-w-sm mx-auto">
    <div class="bg-white rounded-2xl border border-pink-100 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-pink-500 to-pink-600 text-white text-center py-5 px-5">
            <img src="{{ asset('logo.jpg') }}" alt="Nibasa Shibyan" class="w-12 h-12 rounded-xl mx-auto mb-2 object-cover shadow-lg shadow-pink-900/20 border-2 border-white/30">
            <div class="font-bold tracking-widest text-sm uppercase">Nibasa Shibyan Daycare</div>
            <div class="text-pink-100 text-xs mt-0.5">Kartu QR Kedatangan &amp; Penjemputan</div>
        </div>

        <div class="p-7 text-center">
            <div class="inline-block p-4 bg-white border border-pink-100 rounded-xl">
                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)->generate($anak->qr_token) !!}
            </div>

            <div class="mt-5">
                <div class="font-bold text-gray-900 text-lg leading-tight">{{ $anak->nama_lengkap }}</div>
                <div class="text-gray-500 text-sm mt-0.5">
                    {{ ucfirst($anak->kelompok_usia) }} &bull; Paket {{ ucfirst($anak->paket_layanan) }}
                </div>
                <div class="text-gray-500 text-xs mt-1.5 font-mono tracking-wider">{{ $anak->kode_anak }}</div>
            </div>
        </div>

        <div class="bg-pink-50/60 px-5 py-3 text-center text-xs text-pink-700 border-t border-pink-100">
            Tunjukkan QR Code ini ke pengasuh saat mengantar atau menjemput ananda.
        </div>
    </div>

    <div class="mt-5 flex gap-3 print:hidden">
        <button onclick="window.print()" class="flex-1 py-2.5 rounded-xl bg-pink-600 hover:bg-pink-700 text-white text-sm font-semibold transition">
            Simpan / Print Kartu
        </button>
        <a href="{{ route('orang-tua.dashboard') }}" class="px-4 py-2.5 rounded-xl bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-sm font-semibold transition">
            Kembali
        </a>
    </div>
</div>
@endsection

