@extends('layouts.app')
@section('title', 'Ajukan Izin / Cuti')
@section('content')

<div class="max-w-lg">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="{{ route('karyawan.izin.index') }}" class="text-pink-500 hover:text-pink-600 transition-colors duration-150">Izin & Cuti</a>
        <svg class="w-4 h-4 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-900 font-medium">Pengajuan Baru</span>
    </nav>

    {{-- Info box --}}
    <div class="flex items-start gap-3 p-4 bg-pink-50 border border-pink-100 rounded-2xl text-sm text-pink-700 mb-5">
        <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="text-xs">Pengajuan izin akan dikirim ke admin untuk disetujui. Pastikan data yang diisi sudah benar.</p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        {{-- Header --}}
        <div class="px-6 py-5 border-b border-gray-200">
            <h2 class="font-semibold text-gray-900 text-lg">Form Pengajuan Izin</h2>
            <p class="text-sm text-gray-500 mt-0.5">Isi semua kolom dengan benar</p>
        </div>

        <form method="POST" action="{{ route('karyawan.izin.store') }}" enctype="multipart/form-data"
              class="p-6 space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Jenis Izin <span class="text-red-500">*</span>
                </label>
                <select name="jenis" required
                    class="w-full border @error('jenis') border-red-400 @else border-gray-200 @enderror
                           rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
                    <option value="">- Pilih Jenis Izin -</option>
                    <option value="sakit" {{ old('jenis') === 'sakit' ? 'selected' : '' }}>Sakit</option>
                    <option value="cuti" {{ old('jenis') === 'cuti' ? 'selected' : '' }}>Cuti</option>
                    <option value="keperluan_lain" {{ old('jenis') === 'keperluan_lain' ? 'selected' : '' }}>Keperluan Lain</option>
                </select>
                @error('jenis') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Tanggal Mulai <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}"
                        min="{{ today()->format('Y-m-d') }}" required
                        class="w-full border @error('tanggal_mulai') border-red-400 @else border-gray-200 @enderror
                               rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
                    @error('tanggal_mulai') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Tanggal Selesai <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}"
                        min="{{ today()->format('Y-m-d') }}" required
                        class="w-full border @error('tanggal_selesai') border-red-400 @else border-gray-200 @enderror
                               rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
                    @error('tanggal_selesai') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Keterangan</label>
                <textarea name="keterangan" rows="3" placeholder="Jelaskan alasan izin secara singkat..."
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50
                           focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200 resize-none">{{ old('keterangan') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Lampiran
                    <span class="text-gray-500 font-normal ml-1">(PDF / JPG / PNG, maks. 2MB)</span>
                </label>
                <div class="relative border-2 border-dashed border-gray-300 hover:border-pink-400 rounded-xl p-4 transition-colors duration-200 text-center cursor-pointer"
                     x-data="{ fileName: '' }">
                    <input type="file" name="file_lampiran" accept=".pdf,.jpg,.jpeg,.png"
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                        @change="fileName = $event.target.files[0]?.name || ''">
                    <div x-show="!fileName">
                        <svg class="w-8 h-8 text-pink-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        <p class="text-sm text-gray-500">Klik atau seret file ke sini</p>
                        <p class="text-xs text-gray-500 mt-1">Contoh: surat dokter, surat keterangan</p>
                    </div>
                    <div x-show="fileName" class="text-sm text-pink-600 font-medium flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                        </svg>
                        <span x-text="fileName"></span>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-2 border-t border-gray-200">
                <button type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700
                           text-white px-6 py-3 rounded-xl text-sm font-semibold shadow-lg shadow-pink-500/25 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Kirim Pengajuan
                </button>
                <a href="{{ route('karyawan.izin.index') }}"
                    class="flex-1 inline-flex items-center justify-center bg-white border border-pink-200 hover:bg-pink-50
                           text-pink-600 px-6 py-3 rounded-xl text-sm font-semibold transition-all duration-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
