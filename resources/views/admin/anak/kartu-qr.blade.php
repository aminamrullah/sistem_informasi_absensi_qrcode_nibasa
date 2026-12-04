@extends('layouts.app')
@section('title', 'Kartu QR Anak — ' . $anak->nama_lengkap)

@section('content')
<div class="max-w-sm mx-auto">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden print:border-gray-300">
        <div class="bg-gradient-to-r from-pink-500 to-pink-600 text-white text-center py-5 px-5">
            <img src="{{ asset('logo.jpg') }}" alt="Nibasa Shibyan" class="w-12 h-12 rounded-xl mx-auto mb-2 object-cover shadow-lg shadow-pink-900/20 border-2 border-white/30">
            <div class="font-bold tracking-widest text-sm uppercase">Nibasa Shibyan Daycare</div>
            <div class="text-pink-100 text-xs mt-0.5">Kartu QR Presensi &amp; Penjemputan Anak</div>
        </div>

        <div class="p-7 text-center">
            <div class="inline-block p-4 bg-white border border-pink-100 rounded-xl">
                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)->generate($anak->qr_token) !!}
            </div>

            <div class="mt-5">
                <div class="font-semibold text-gray-900 text-lg leading-tight">{{ $anak->nama_lengkap }}</div>
                <div class="text-gray-500 text-sm mt-0.5">
                    {{ ucfirst($anak->kelompok_usia) }} &bull; Paket {{ ucfirst($anak->paket_layanan) }}
                </div>
                <div class="text-gray-500 text-xs mt-1.5 font-mono tracking-wider">ID: {{ $anak->kode_anak }}</div>
                <div class="text-xs text-gray-400 mt-1">Orang Tua/Wali: {{ $anak->orangTua?->nama_lengkap ?? '-' }}</div>
            </div>
        </div>

        <div class="bg-gray-50 px-5 py-3 text-center text-xs text-gray-500 border-t border-gray-100">
            Tunjukkan QR Code ini kepada pengasuh saat kedatangan &amp; penjemputan anak
        </div>
    </div>

    <div class="flex gap-3 mt-5 print:hidden">
        <button onclick="window.print()"
            class="flex-1 inline-flex items-center justify-center gap-2 bg-pink-600 hover:bg-pink-700 text-white py-2.5 rounded-xl text-sm font-semibold shadow-sm transition">
            Print Kartu
        </button>
        <form method="POST" action="{{ route('admin.anak.regenerate-qr', $anak) }}" class="flex-shrink-0">
            @csrf
            <button type="button" onclick="Swal.fire({ title:'Perbarui QR Anak?', text:'QR Code lama tidak akan berlaku lagi.', icon:'warning', showCancelButton:true, confirmButtonColor:'#ec4899', cancelButtonColor:'#6b7280', confirmButtonText:'Ya, Perbarui', cancelButtonText:'Batal' }).then((r)=>{ if(r.isConfirmed) this.closest('form').submit() })"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-xl text-sm font-medium transition">
                Refresh QR
            </button>
        </form>
        <a href="{{ route('admin.anak.index') }}"
            class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 rounded-xl text-sm font-semibold transition">
            Kembali
        </a>
    </div>
</div>
@endsection

