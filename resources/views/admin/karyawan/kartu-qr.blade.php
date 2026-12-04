@extends('layouts.app')
@section('title', 'Kartu QR — ' . $karyawan->nama_lengkap)
@section('content')

<div class="max-w-sm mx-auto">

    {{-- Kartu QR --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden print:border-gray-300">

        {{-- Header kartu --}}
        <div class="bg-gradient-to-r from-pink-500 to-pink-600 text-white text-center py-5 px-5">
            <img src="{{ asset('logo.jpg') }}" alt="Nibasa Shibyan" class="w-12 h-12 rounded-xl mx-auto mb-2 object-cover shadow-lg shadow-pink-900/20 border-2 border-white/30">
            <div class="font-bold tracking-widest text-sm uppercase">Nibasa Shibyan Daycare</div>
            <div class="text-pink-200 text-xs mt-0.5">Kartu Absensi Karyawan</div>
        </div>

        {{-- QR Code area --}}
        <div class="p-7 text-center">
            <div class="inline-block p-4 bg-white border border-pink-100 rounded-xl">
                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)->generate($karyawan->qr_token) !!}
            </div>

            <div class="mt-5">
                <div class="font-semibold text-gray-900 text-lg leading-tight">{{ $karyawan->nama_lengkap }}</div>
                <div class="text-gray-500 text-sm mt-0.5">
                    {{ ucfirst($karyawan->jabatan) }}@if($karyawan->divisi) · {{ $karyawan->divisi }}@endif
                </div>
                <div class="text-gray-500 text-xs mt-1.5 font-mono tracking-wider">NIK: {{ $karyawan->nik }}</div>
            </div>
        </div>

        {{-- Footer kartu --}}
        <div class="bg-gray-100 px-5 py-3 text-center text-xs text-gray-500 border-t border-gray-200">
            Scan QR ini di halaman scanner absensi
        </div>
    </div>

    {{-- Tombol aksi (tidak terprint) --}}
    <div class="flex gap-3 mt-5 print:hidden">
        <button onclick="window.print()"
            class="flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-pink-500/25 transition-all duration-200 hover:-translate-y-0.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Print Kartu
        </button>
        <form method="POST" action="{{ route('admin.karyawan.regenerate-qr', $karyawan) }}" class="flex-shrink-0">
            @csrf
            <button type="button" onclick="Swal.fire({ title:'Regenerate QR?', text:'Token lama tidak bisa dipakai lagi.', icon:'warning', showCancelButton:true, confirmButtonColor:'#ec4899', cancelButtonColor:'#6b7280', confirmButtonText:'Ya, regenerate!', cancelButtonText:'Batal' }).then((r)=>{ if(r.isConfirmed) this.closest('form').submit() })"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-xl text-sm font-medium transition-colors duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Refresh QR
            </button>
        </form>
        <a href="{{ route('admin.karyawan.show', $karyawan) }}"
            class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-white border border-pink-200 hover:bg-pink-50 text-pink-600 rounded-xl text-sm font-semibold transition-colors duration-150">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
    </div>
</div>

@push('styles')
<style>
@media print {
    aside, header, nav, .print\:hidden { display: none !important; }
    main { padding: 0 !important; background: white !important; }
    .max-w-sm { max-width: 320px; margin: 20px auto; }
    body { background: white; }
    .rounded-xl { border-radius: 12px; }
}
</style>
@endpush

@endsection
