@extends('layouts.app')
@section('title', 'Edit Shift - ' . $shift->nama_shift)
@section('content')

{{-- Breadcrumb --}}
<nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
    <a href="{{ route('admin.shift.index') }}" class="hover:text-pink-500 transition-colors duration-150">Shift</a>
    <svg class="w-4 h-4 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <a href="{{ route('admin.shift.show', $shift) }}" class="hover:text-pink-500 transition-colors duration-150">{{ $shift->nama_shift }}</a>
    <svg class="w-4 h-4 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <span class="text-gray-900 font-medium">Edit</span>
</nav>

<div class="max-w-lg">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        {{-- Header --}}
        <div class="px-6 py-5 border-b border-gray-200">
            <h1 class="font-semibold text-gray-900 text-lg">Edit Shift</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ $shift->nama_shift }}</p>
        </div>

        <form method="POST" action="{{ route('admin.shift.update', $shift) }}" class="p-6 space-y-5">
            @csrf @method('PUT')

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                <div class="flex items-center gap-2 text-red-700 font-medium text-sm mb-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    Terdapat kesalahan
                </div>
                <ul class="text-xs text-red-600 list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
            @endif

            {{-- Nama Shift --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Nama Shift <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_shift" value="{{ old('nama_shift', $shift->nama_shift) }}"
                    required
                    class="w-full border @error('nama_shift') border-red-400 bg-red-50 @else border-gray-200 @enderror rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
                @error('nama_shift')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            {{-- Jam Masuk & Keluar --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Jam Masuk <span class="text-red-500">*</span>
                    </label>
                    <input type="time" name="jam_masuk"
                        value="{{ old('jam_masuk', \Carbon\Carbon::parse($shift->jam_masuk)->format('H:i')) }}"
                        required
                        class="w-full border @error('jam_masuk') border-red-400 @else border-gray-200 @enderror rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
                    @error('jam_masuk')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Jam Keluar <span class="text-red-500">*</span>
                    </label>
                    <input type="time" name="jam_keluar"
                        value="{{ old('jam_keluar', \Carbon\Carbon::parse($shift->jam_keluar)->format('H:i')) }}"
                        required
                        class="w-full border @error('jam_keluar') border-red-400 @else border-gray-200 @enderror rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
                    @error('jam_keluar')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Toleransi --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Toleransi Keterlambatan</label>
                <div class="relative">
                    <input type="number" name="toleransi_terlambat_menit"
                        value="{{ old('toleransi_terlambat_menit', $shift->toleransi_terlambat_menit) }}"
                        min="0" max="120"
                        class="w-full border border-gray-200 rounded-xl pl-4 pr-16 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
                    <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs text-gray-500 font-medium">menit</span>
                </div>
            </div>

            {{-- Toggle aktif --}}
            <div class="flex items-center justify-between p-4 bg-pink-50/30 rounded-xl border border-gray-200">
                <div>
                    <div class="text-sm font-medium text-gray-900">Status Shift</div>
                    <div class="text-xs text-gray-500 mt-0.5">Shift nonaktif tidak bisa dipilih untuk karyawan</div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $shift->is_active) ? 'checked' : '' }} class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-pink-500/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-pink-500"></div>
                    <span class="ml-2 text-xs font-medium text-gray-600 peer-checked:text-pink-700">Aktif</span>
                </label>
            </div>

            {{-- Action buttons --}}
            <div class="flex gap-3 pt-2 border-t border-gray-200">
                <button type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-pink-500/25 transition-all duration-200 hover:-translate-y-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.shift.show', $shift) }}"
                    class="flex-1 inline-flex items-center justify-center bg-white border border-pink-200 hover:bg-pink-50 text-pink-600 py-2.5 rounded-xl text-sm font-semibold transition-colors duration-150">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
