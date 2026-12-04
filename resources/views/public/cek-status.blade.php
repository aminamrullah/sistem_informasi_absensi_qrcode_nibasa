@extends('layouts.public')
@section('title', 'Cek Status Pendaftaran - Nibasa Shibyan Daycare')

@section('content')
<div class="max-w-xl mx-auto px-4 sm:px-6 py-14">
    <div class="text-center mb-8">
        <h1 class="text-2xl font-extrabold text-gray-900">Lacak Status Pendaftaran</h1>
        <p class="text-sm text-gray-600 mt-2">Masukkan kode pendaftaran yang Anda terima setelah mengisi formulir.</p>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 rounded-2xl p-4 text-sm text-emerald-800 font-medium">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('pendaftaran.cek') }}" class="flex gap-2 mb-8">
        <input type="text" name="kode" value="{{ $kode }}" placeholder="Contoh: REG-20261127-ABCD"
            class="flex-1 rounded-xl border border-gray-200 px-4 py-3 text-sm focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 outline-none">
        <button type="submit" class="px-5 py-3 rounded-xl bg-pink-600 hover:bg-pink-700 text-white font-bold text-sm transition">
            Cek Status
        </button>
    </form>

    @if($kode !== '')
        @if($pendaftaran)
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <div>
                        <div class="text-xs text-gray-400 font-semibold">Kode Pendaftaran</div>
                        <div class="font-mono font-bold text-gray-900">{{ $pendaftaran->kode_pendaftaran }}</div>
                    </div>
                    @php
                        $badge = match($pendaftaran->status) {
                            'diterima' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'ditolak' => 'bg-red-50 text-red-700 border-red-200',
                            default => 'bg-amber-50 text-amber-700 border-amber-200',
                        };
                    @endphp
                    <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $badge }} uppercase">
                        {{ $pendaftaran->status }}
                    </span>
                </div>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div>
                        <div class="text-xs text-gray-400">Nama Anak</div>
                        <div class="font-semibold text-gray-800">{{ $pendaftaran->nama_anak }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-400">Orang Tua</div>
                        <div class="font-semibold text-gray-800">{{ $pendaftaran->nama_orang_tua }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-400">Paket Layanan</div>
                        <div class="font-semibold text-gray-800 capitalize">{{ $pendaftaran->paket_layanan }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-400">Consent UU PDP</div>
                        <div class="font-semibold text-emerald-700">Tercatat ({{ $pendaftaran->consent_at?->format('d/m/Y H:i') }})</div>
                    </div>
                </div>
                @if($pendaftaran->status === 'diterima')
                    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-xs text-emerald-800">
                        Selamat! Pendaftaran telah disetujui. Anda dapat masuk ke <strong>Portal Orang Tua</strong> menggunakan email <strong>{{ $pendaftaran->email_orang_tua }}</strong>.
                        <div class="mt-2">
                            <a href="{{ route('login') }}" class="inline-block font-bold underline text-emerald-900">Masuk ke Portal Sekarang &rarr;</a>
                        </div>
                    </div>
                @elseif($pendaftaran->catatan_admin)
                    <div class="bg-gray-50 rounded-xl p-3 text-xs text-gray-600">
                        <strong>Catatan Admin:</strong> {{ $pendaftaran->catatan_admin }}
                    </div>
                @endif
            </div>
        @else
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 text-sm text-amber-800 text-center">
                Kode pendaftaran <strong>{{ $kode }}</strong> tidak ditemukan. Pastikan penulisan kode sudah benar.
            </div>
        @endif
    @endif
</div>
@endsection

