@extends('layouts.app')
@section('title', 'Profil & Kontrol Privasi UU PDP')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <h3 class="font-bold text-gray-800 mb-4">Profil Orang Tua & Password</h3>
        <form method="POST" action="{{ route('orang-tua.profil.update') }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap *</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $orangTua?->nama_lengkap) }}" required class="w-full rounded-xl border border-gray-200 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nomor WhatsApp *</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $orangTua?->no_hp) }}" required class="w-full rounded-xl border border-gray-200 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Kecamatan Domisili *</label>
                <input type="text" name="domisili_kecamatan" value="{{ old('domisili_kecamatan', $orangTua?->domisili_kecamatan) }}" required class="w-full rounded-xl border border-gray-200 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Alamat *</label>
                <textarea name="alamat" rows="2" required class="w-full rounded-xl border border-gray-200 px-3.5 py-2 text-sm">{{ old('alamat', $orangTua?->alamat) }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-3 pt-2 border-t border-gray-100">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Password Baru (Opsional)</label>
                    <input type="password" name="password" class="w-full rounded-xl border border-gray-200 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="w-full rounded-xl border border-gray-200 px-3.5 py-2 text-sm">
                </div>
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-pink-600 text-white text-sm font-bold">Simpan Profil</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-pink-200 p-6 shadow-sm space-y-4">
        <h3 class="font-bold text-gray-800">Kontrol Persetujuan Data Pribadi Anak (UU PDP)</h3>
        <p class="text-xs text-gray-600">Sesuai hak subjek data pada UU No. 27 Tahun 2022, Anda berhak mengubah atau mencabut persetujuan publikasi foto kegiatan anak di web/media sosial kapan saja.</p>
        @foreach($anakList as $anak)
            <form method="POST" action="{{ route('orang-tua.anak.consent', $anak) }}" class="p-4 rounded-xl bg-pink-50/50 border border-pink-100 space-y-3">
                @csrf @method('PUT')
                <div class="font-bold text-sm text-gray-900">{{ $anak->nama_lengkap }} ({{ $anak->kode_anak }})</div>
                <label class="flex items-center gap-2.5 text-xs text-gray-700 cursor-pointer">
                    <input type="checkbox" name="consent_foto_web" value="1" @checked($anak->consent_foto_web) class="rounded text-pink-600">
                    Izinkan publikasi foto/video kegiatan anak di media resmi Nibasa Daycare
                </label>
                <div class="flex items-center justify-between">
                    <span class="text-[11px] text-gray-400">Terakhir diperbarui: {{ $anak->consent_signed_at?->format('d/m/Y H:i') ?? '-' }}</span>
                    <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-pink-600 text-white text-xs font-bold">Perbarui Persetujuan</button>
                </div>
            </form>
        @endforeach
    </div>
</div>
@endsection

