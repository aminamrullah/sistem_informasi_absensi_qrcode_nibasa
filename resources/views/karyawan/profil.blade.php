@extends('layouts.app')
@section('title', 'Profil Karyawan & Ganti Password')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- Banner Header Profil --}}
    <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6 overflow-hidden relative">
        <div class="absolute -top-12 -right-12 w-48 h-48 bg-gradient-to-br from-pink-500/10 to-rose-500/5 rounded-full blur-2xl pointer-events-none"></div>

        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5">
            {{-- Foto Profil --}}
            <div class="relative group">
                <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-pink-500 to-pink-600 text-white flex items-center justify-center font-extrabold text-3xl shadow-lg shadow-pink-500/30 overflow-hidden ring-4 ring-pink-50 flex-shrink-0">
                    @if($karyawan->foto_url)
                        <img src="{{ $karyawan->foto_url }}" alt="{{ $karyawan->nama_lengkap }}" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr($karyawan->nama_lengkap, 0, 1)) }}
                    @endif
                </div>
            </div>

            {{-- Ringkasan Identitas --}}
            <div class="text-center sm:text-left flex-1">
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 mb-1.5">
                    <h2 class="text-xl font-bold text-gray-900">{{ $karyawan->nama_lengkap }}</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-pink-100 text-pink-800 border border-pink-200">
                        {{ ucfirst($karyawan->jabatan) }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                        {{ ucfirst($karyawan->status) }}
                    </span>
                </div>

                <div class="text-xs text-gray-500 font-medium flex flex-wrap items-center justify-center sm:justify-start gap-x-4 gap-y-1">
                    <span>NIP/NIK: <strong class="text-gray-800 font-mono">{{ $karyawan->nik }}</strong></span>
                    <span>Divisi: <strong class="text-gray-800">{{ $karyawan->divisi ?? 'Umum' }}</strong></span>
                    <span>Email: <strong class="text-gray-800">{{ $user->email }}</strong></span>
                </div>

                <div class="mt-4 pt-3 border-t border-gray-100 flex flex-wrap items-center justify-center sm:justify-start gap-4 text-xs">
                    <div class="bg-gray-50 px-3 py-1.5 rounded-xl border border-gray-200/60">
                        <span class="text-gray-500">Bergabung:</span>
                        <strong class="text-gray-800 ml-1">{{ $karyawan->tanggal_bergabung?->translatedFormat('d M Y') ?? '1 Jan 2024' }}</strong>
                    </div>
                    <div class="bg-pink-50 px-3 py-1.5 rounded-xl border border-pink-100">
                        <span class="text-pink-700 font-medium">Sisa Cuti Tahunan:</span>
                        <strong class="text-pink-900 ml-1">{{ $karyawan->kuota_cuti_tahunan ?? 12 }} Hari</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Grid 2 Kolom: Edit Biodata & Ganti Password --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Form 1: Ubah Biodata Profil --}}
        <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6">
            <div class="flex items-center gap-3 mb-5 pb-3 border-b border-gray-100">
                <div class="w-10 h-10 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-gray-900">Ubah Biodata Diri</h3>
                    <p class="text-xs text-gray-500">Perbarui kontak dan foto profil Anda</p>
                </div>
            </div>

            <form action="{{ route('karyawan.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $karyawan->nama_lengkap) }}" required
                        class="w-full rounded-xl border-gray-300 text-sm focus:ring-pink-500 focus:border-pink-500 shadow-sm">
                    @error('nama_lengkap') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full rounded-xl border-gray-300 text-sm focus:ring-pink-500 focus:border-pink-500 shadow-sm">
                    @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nomor WhatsApp / HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $karyawan->no_hp) }}" placeholder="Contoh: 081234567890"
                        class="w-full rounded-xl border-gray-300 text-sm focus:ring-pink-500 focus:border-pink-500 shadow-sm">
                    @error('no_hp') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Ganti Foto Profil (Opsional)</label>
                    <input type="file" name="foto" accept="image/png, image/jpeg, image/jpg"
                        class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-pink-50 file:text-pink-700 hover:file:bg-pink-100">
                    <p class="text-[11px] text-gray-400 mt-1">Format: JPG, JPEG, PNG (Maksimal 2 MB)</p>
                    @error('foto') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-3 border-t border-gray-100 flex justify-end">
                    <button type="submit"
                        class="bg-pink-600 hover:bg-pink-700 text-white font-bold text-xs px-5 py-2.5 rounded-xl shadow-md shadow-pink-500/25 transition active:scale-95">
                        Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>

        {{-- Form 2: Ganti Password --}}
        <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6" x-data="{ showOld: false, showNew: false, showConfirm: false }">
            <div class="flex items-center gap-3 mb-5 pb-3 border-b border-gray-100">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-100 to-pink-50 text-pink-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-gray-900">Ganti Password</h3>
                    <p class="text-xs text-gray-500">Perbarui kata sandi akun untuk keamanan</p>
                </div>
            </div>

            <form action="{{ route('karyawan.profil.password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                {{-- Password Lama --}}
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Password Saat Ini</label>
                    <div class="relative">
                        <input :type="showOld ? 'text' : 'password'" name="password_lama" required placeholder="Masukkan password saat ini"
                            class="w-full rounded-xl border-gray-300 pr-10 text-sm focus:ring-pink-500 focus:border-pink-500 shadow-sm @error('password_lama') border-red-400 @enderror">
                        <button type="button" @click="showOld = !showOld" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <svg x-show="!showOld" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="showOld" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                    @error('password_lama') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Password Baru --}}
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Password Baru (Min. 8 Karakter)</label>
                    <div class="relative">
                        <input :type="showNew ? 'text' : 'password'" name="password" required placeholder="Minimal 8 karakter"
                            class="w-full rounded-xl border-gray-300 pr-10 text-sm focus:ring-pink-500 focus:border-pink-500 shadow-sm @error('password') border-red-400 @enderror">
                        <button type="button" @click="showNew = !showNew" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <svg x-show="!showNew" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="showNew" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                    @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Konfirmasi Password Baru --}}
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Ulangi Password Baru</label>
                    <div class="relative">
                        <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" required placeholder="Ketik ulang password baru"
                            class="w-full rounded-xl border-gray-300 pr-10 text-sm focus:ring-pink-500 focus:border-pink-500 shadow-sm">
                        <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                </div>

                <div class="pt-3 border-t border-gray-100 flex justify-end">
                    <button type="submit"
                        class="bg-gray-800 hover:bg-gray-900 text-white font-bold text-xs px-5 py-2.5 rounded-xl shadow-md transition active:scale-95">
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>

    </div>

    {{-- Card Logout Khusus Mobile --}}
    <div class="lg:hidden bg-white rounded-3xl border border-gray-200 shadow-sm p-4 text-center">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="inline-flex items-center justify-center gap-2 w-full bg-red-50 hover:bg-red-100 text-red-600 font-bold text-xs py-3 rounded-2xl border border-red-200 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Keluar dari Akun (Logout)
            </button>
        </form>
    </div>

</div>
@endsection

