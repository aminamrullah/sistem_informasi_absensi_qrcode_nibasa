@extends('layouts.app')
@section('title', 'Edit Karyawan - ' . $karyawan->nama_lengkap)
@section('content')

{{-- Breadcrumb --}}
<nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
    <a href="{{ route('admin.karyawan.index') }}" class="hover:text-pink-600 transition-colors duration-200">Karyawan</a>
    <svg class="w-4 h-4 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <a href="{{ route('admin.karyawan.show', $karyawan) }}" class="hover:text-pink-600 transition-colors duration-200 truncate max-w-[180px]">{{ $karyawan->nama_lengkap }}</a>
    <svg class="w-4 h-4 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <span class="text-gray-900 font-medium">Edit</span>
</nav>

<div class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        {{-- Header --}}
        <div class="px-6 py-5 border-b border-gray-200">
            <h1 class="font-semibold text-gray-900 text-lg">Edit Karyawan</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ $karyawan->nama_lengkap }}</p>
        </div>

        <form method="POST" action="{{ route('admin.karyawan.update', $karyawan) }}" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf @method('PUT')

            {{-- Error summary --}}
            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                <div class="flex items-center gap-2 text-red-700 font-medium text-sm mb-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    Terdapat kesalahan input
                </div>
                <ul class="list-disc list-inside space-y-1 text-xs text-red-600">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
            @endif

            {{-- Identitas --}}
            <div>
                <h3 class="font-medium text-gray-900 text-sm mb-4">Identitas Karyawan</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">NIK <span class="text-red-500">*</span></label>
                        <input type="text" name="nik" value="{{ old('nik', $karyawan->nik) }}" required
                            class="w-full border @error('nik') border-red-400 bg-red-50 @else border-gray-200 @enderror rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white transition-all duration-200">
                        @error('nik')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Jabatan <span class="text-red-500">*</span></label>
                        <select name="jabatan"
                            class="w-full border @error('jabatan') border-red-400 @else border-gray-200 @enderror rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white transition-all duration-200">
                            <option value="karyawan" {{ old('jabatan', $karyawan->jabatan) === 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                            <option value="guru" {{ old('jabatan', $karyawan->jabatan) === 'guru' ? 'selected' : '' }}>Guru</option>
                            <option value="admin" {{ old('jabatan', $karyawan->jabatan) === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="pimpinan" {{ old('jabatan', $karyawan->jabatan) === 'pimpinan' ? 'selected' : '' }}>Pimpinan (Kepala Sekolah)</option>
                        </select>
                        @error('jabatan')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $karyawan->nama_lengkap) }}" required
                            class="w-full border @error('nama_lengkap') border-red-400 bg-red-50 @else border-gray-200 @enderror rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white transition-all duration-200">
                        @error('nama_lengkap')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <hr class="border-gray-200">

            {{-- Kontak & Divisi --}}
            <div>
                <h3 class="font-medium text-gray-900 text-sm mb-4">Kontak & Divisi</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Divisi</label>
                        <input type="text" name="divisi" value="{{ old('divisi', $karyawan->divisi) }}" placeholder="cth: Pengajar, Administrasi"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white transition-all duration-200">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">No. HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $karyawan->no_hp) }}" placeholder="cth: 081234567890"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white transition-all duration-200">
                    </div>
                </div>
            </div>

            <hr class="border-gray-200">

            {{-- Status Kepegawaian --}}
            <div>
                <h3 class="font-medium text-gray-900 text-sm mb-4">Status Kepegawaian</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal Bergabung</label>
                        <input type="date" name="tanggal_bergabung"
                            value="{{ old('tanggal_bergabung', $karyawan->tanggal_bergabung?->format('Y-m-d')) }}"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white transition-all duration-200">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                        <select name="status"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white transition-all duration-200">
                            <option value="aktif" {{ old('status', $karyawan->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status', $karyawan->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>

            <hr class="border-gray-200">

            {{-- Foto Profil --}}
            <div x-data="{ photoPreview: null }">
                <h3 class="font-medium text-gray-900 text-sm mb-4">Foto Profil</h3>
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-gray-100 border border-gray-200 overflow-hidden flex items-center justify-center text-gray-400 flex-shrink-0">
                        <template x-if="photoPreview">
                            <img :src="photoPreview" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!photoPreview">
                            @if($karyawan->foto_url)
                                <img src="{{ $karyawan->foto_url }}" alt="{{ $karyawan->nama_lengkap }}" class="w-full h-full object-cover">
                            @else
                                <span class="font-bold text-xl text-pink-600">{{ strtoupper(substr($karyawan->nama_lengkap, 0, 1)) }}</span>
                            @endif
                        </template>
                    </div>
                    <div class="flex-1">
                        <input type="file" name="foto" id="foto" accept="image/png, image/jpeg, image/jpg"
                            @change="
                                const file = $event.target.files[0];
                                if (file) {
                                    const reader = new FileReader();
                                    reader.onload = (e) => { photoPreview = e.target.result; };
                                    reader.readAsDataURL(file);
                                }
                            "
                            class="block w-full text-xs text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-pink-50 file:text-pink-700 hover:file:bg-pink-100 cursor-pointer">
                        <p class="text-[11px] text-gray-400 mt-1">Kosongkan jika tidak ingin mengubah foto. Format: JPG, JPEG, PNG (Maksimal 2 MB)</p>
                    </div>
                </div>
                @error('foto')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Action buttons --}}
            <div class="flex flex-col sm:flex-row gap-3 pt-2 border-t border-gray-200">
                <button type="submit"
                    class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white px-6 py-3 rounded-xl text-sm font-semibold shadow-lg shadow-pink-500/25 transition-all duration-200 hover:-translate-y-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.karyawan.show', $karyawan) }}"
                    class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 bg-white border border-pink-200 hover:bg-pink-50 text-pink-600 px-6 py-3 rounded-xl text-sm font-semibold transition-all duration-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
