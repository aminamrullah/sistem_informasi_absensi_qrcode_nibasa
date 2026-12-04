@extends('layouts.app')
@section('title', 'Form Pengajuan Lembur')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('karyawan.lembur.index') }}" class="inline-flex items-center gap-1.5 text-xs text-gray-500 hover:text-pink-600 font-semibold mb-2 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Daftar Lembur
        </a>
        <h2 class="text-xl font-bold text-gray-900">Ajukan Jam Lembur</h2>
        <p class="text-xs text-gray-500 mt-0.5">Isi rincian tanggal, jam pelaksanaan lembur, serta alasan penugasan.</p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <form action="{{ route('karyawan.lembur.store') }}" method="POST">
            @csrf

            <div class="space-y-4">
                <div>
                    <label for="tanggal" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Tanggal Lembur</label>
                    <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', today()->toDateString()) }}" required
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-pink-500 focus:ring-pink-500 text-sm">
                    @error('tanggal') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="jam_mulai" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Jam Mulai</label>
                        <input type="time" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai', '16:00') }}" required
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-pink-500 focus:ring-pink-500 text-sm">
                        @error('jam_mulai') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="jam_selesai" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Jam Selesai</label>
                        <input type="time" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai', '18:00') }}" required
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-pink-500 focus:ring-pink-500 text-sm">
                        @error('jam_selesai') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="alasan_lembur" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Alasan / Kegiatan Lembur</label>
                    <textarea id="alasan_lembur" name="alasan_lembur" rows="3" required placeholder="Contoh: Menjaga balita overtime karena penjemputan wali terlambat / Menyusun modul ajar daycare"
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-pink-500 focus:ring-pink-500 text-sm">{{ old('alasan_lembur') }}</textarea>
                    @error('alasan_lembur') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-6 pt-5 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('karyawan.lembur.index') }}" class="px-4 py-2.5 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-50 text-xs font-semibold transition">
                    Batal
                </a>
                <button type="submit"
                    class="bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-md shadow-pink-500/25 transition active:scale-95">
                    Kirim Pengajuan Lembur
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

