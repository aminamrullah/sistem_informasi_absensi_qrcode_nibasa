@extends('layouts.app')
@section('title', 'Edit Absensi - ' . $absensi->karyawan->nama_lengkap)
@section('content')

{{-- Breadcrumb --}}
<nav class="flex items-center gap-1.5 text-sm text-gray-500 mb-6">
    <a href="{{ route('admin.absensi.index') }}" class="hover:text-pink-600 transition-colors duration-200">Absensi</a>
    <svg class="w-4 h-4 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <span class="text-gray-900 font-medium">Edit Manual</span>
</nav>

<div class="max-w-lg">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        {{-- Header --}}
        <div class="px-6 py-5 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-pink-100 to-pink-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="font-semibold text-gray-900">Edit Data Absensi</h1>
                    <p class="text-sm text-gray-500">Koreksi manual oleh admin</p>
                </div>
            </div>
        </div>

        {{-- Info karyawan (read-only) --}}
        <div class="mx-6 mt-5 p-4 bg-gray-100 border border-gray-200 rounded-xl">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-gradient-to-br from-pink-200 to-pink-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <span class="font-bold text-pink-600 text-sm">{{ strtoupper(substr($absensi->karyawan->nama_lengkap, 0, 1)) }}</span>
                </div>
                <div>
                    <div class="font-medium text-gray-900 text-sm">{{ $absensi->karyawan->nama_lengkap }}</div>
                    <div class="text-xs text-gray-500">{{ $absensi->tanggal->translatedFormat('l, d F Y') }}</div>
                </div>
                @if($absensi->shift)
                <span class="ml-auto text-xs px-2.5 py-1 bg-pink-100 text-pink-600 rounded-lg font-semibold">
                    {{ $absensi->shift->nama_shift }}
                </span>
                @endif
            </div>
        </div>

        {{-- Warning --}}
        <div class="mx-6 mt-3 p-3 bg-amber-50 border border-amber-200 rounded-xl flex items-start gap-2">
            <svg class="w-4 h-4 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <p class="text-xs text-amber-700">Perubahan manual akan tercatat sebagai koreksi admin. Gunakan hanya jika diperlukan.</p>
        </div>

        <form method="POST" action="{{ route('admin.absensi.update', $absensi) }}" class="p-6 space-y-5">
            @csrf @method('PUT')

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                <ul class="text-xs text-red-600 list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
            @endif

            {{-- Waktu masuk & keluar --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Waktu Masuk</label>
                    <input type="datetime-local" name="waktu_masuk"
                        value="{{ old('waktu_masuk', $absensi->waktu_masuk?->format('Y-m-d\TH:i')) }}"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
                    @error('waktu_masuk')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Waktu Keluar</label>
                    <input type="datetime-local" name="waktu_keluar"
                        value="{{ old('waktu_keluar', $absensi->waktu_keluar?->format('Y-m-d\TH:i')) }}"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
                    @error('waktu_keluar')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Status --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Status Kehadiran</label>
                <select name="status"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
                    @foreach(['hadir' => 'Hadir', 'terlambat' => 'Terlambat', 'izin' => 'Izin', 'alpha' => 'Alpha'] as $val => $label)
                    <option value="{{ $val }}" {{ old('status', $absensi->status) === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Keterangan --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Keterangan</label>
                <textarea name="keterangan" rows="3"
                    placeholder="Alasan perubahan atau catatan admin..."
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none resize-none transition-all duration-200">{{ old('keterangan', $absensi->keterangan) }}</textarea>
                @error('keterangan')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Action buttons --}}
            <div class="flex gap-3 pt-4 border-t border-gray-200">
                <button type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white py-3 rounded-xl text-sm font-semibold shadow-lg shadow-pink-500/25 transition-all duration-200 hover:-translate-y-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.absensi.index') }}"
                    class="flex-1 inline-flex items-center justify-center bg-white border border-pink-200 hover:bg-pink-50 text-pink-600 py-3 rounded-xl text-sm font-semibold transition-all duration-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection