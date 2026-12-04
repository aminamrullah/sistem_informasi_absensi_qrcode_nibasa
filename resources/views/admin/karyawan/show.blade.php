@extends('layouts.app')
@section('title', 'Detail — ' . $karyawan->nama_lengkap)
@section('content')

{{-- Breadcrumb --}}
<nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
    <a href="{{ route('admin.karyawan.index') }}" class="hover:text-pink-500 transition-colors duration-150">Karyawan</a>
    <svg class="w-4 h-4 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <span class="text-gray-900 font-medium truncate max-w-[200px]">{{ $karyawan->nama_lengkap }}</span>
</nav>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ===== KOLOM KIRI ===== --}}
    <div class="lg:col-span-1 space-y-6">

        {{-- Kartu Profil --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            {{-- Avatar section --}}
            <div class="px-6 pt-8 pb-6 text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-pink-200 to-pink-100 rounded-full flex items-center justify-center mx-auto overflow-hidden ring-4 ring-pink-50">
                    @if($karyawan->foto_url)
                        <img src="{{ $karyawan->foto_url }}" alt="{{ $karyawan->nama_lengkap }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-3xl font-bold text-pink-600">{{ strtoupper(substr($karyawan->nama_lengkap, 0, 1)) }}</span>
                    @endif
                </div>
                <div class="mt-4">
                    <div class="font-semibold text-gray-900 text-lg leading-tight">{{ $karyawan->nama_lengkap }}</div>
                    <div class="text-sm text-gray-500 mt-1">
                        {{ ucfirst($karyawan->jabatan) }}@if($karyawan->divisi) · {{ $karyawan->divisi }}@endif
                    </div>
                    <div class="text-xs font-mono text-gray-500 mt-1">NIK: {{ $karyawan->nik }}</div>
                    @if($karyawan->status === 'aktif')
                        <span class="inline-block mt-3 text-xs font-semibold px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/50">Aktif</span>
                    @else
                        <span class="inline-block mt-3 text-xs font-semibold px-2.5 py-1 rounded-lg bg-red-50 text-red-700 ring-1 ring-red-200/50">Nonaktif</span>
                    @endif
                </div>
            </div>

            {{-- Info list --}}
            <div class="border-t border-gray-200 px-5 py-4 space-y-3">
                @if($karyawan->no_hp)
                <div class="flex items-center gap-3 text-sm text-gray-600">
                    <div class="w-7 h-7 bg-gradient-to-br from-pink-100 to-pink-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-3.5 h-3.5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    {{ $karyawan->no_hp }}
                </div>
                @endif
                @if($karyawan->user)
                <div class="flex items-center gap-3 text-sm text-gray-600">
                    <div class="w-7 h-7 bg-gradient-to-br from-pink-100 to-pink-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-3.5 h-3.5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <span class="truncate">{{ $karyawan->user->email }}</span>
                </div>
                @endif
                @if($karyawan->tanggal_bergabung)
                <div class="flex items-center gap-3 text-sm text-gray-600">
                    <div class="w-7 h-7 bg-gradient-to-br from-pink-100 to-pink-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-3.5 h-3.5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    Bergabung {{ $karyawan->tanggal_bergabung->translatedFormat('d F Y') }}
                </div>
                @endif
            </div>

            {{-- Action buttons --}}
            <div class="border-t border-gray-200 px-5 py-4 flex gap-2">
                <!-- <a href="{{ route('admin.karyawan.kartu-qr', $karyawan) }}" target="_blank"
                    class="flex-1 inline-flex items-center justify-center gap-1.5 text-xs bg-amber-50 hover:bg-amber-100 text-amber-700 px-3 py-2 rounded-xl font-medium transition-colors duration-150">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                    Kartu QR
                </a> -->
                <a href="{{ route('admin.karyawan.edit', $karyawan) }}"
                    class="flex-1 inline-flex items-center justify-center gap-1.5 text-xs bg-white border border-pink-200 hover:bg-pink-50 text-pink-600 px-3 py-2 rounded-xl font-semibold transition-colors duration-150">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </a>
            </div>
        </div>

        {{-- Reset Password --}}
        @if($karyawan->user)
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center gap-2">
                <div class="w-7 h-7 bg-gradient-to-br from-orange-100 to-orange-50 rounded-xl flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                </div>
                <h4 class="font-medium text-sm text-gray-900">Reset Password</h4>
            </div>
            <div class="p-5">
                <form method="POST" action="{{ route('admin.karyawan.reset-password', $karyawan->user) }}"
                      x-data="{ show: false }" class="space-y-3">
                    @csrf @method('PUT')
                    <div>
                        <label class="text-xs font-medium text-gray-600 block mb-1.5">Password Baru</label>
                        <input :type="show ? 'text' : 'password'" name="password"
                            class="w-full border @error('password') border-red-400 bg-red-50 @else border-gray-200 @enderror rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200"
                            placeholder="Min. 8 karakter">
                        @error('password')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="text-xs font-medium text-gray-600 block mb-1.5">Konfirmasi Password</label>
                        <input :type="show ? 'text' : 'password'" name="password_confirmation"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200"
                            placeholder="Ulangi password">
                    </div>
                    <label class="flex items-center gap-2 text-xs text-gray-500 cursor-pointer select-none">
                        <input type="checkbox" @change="show = !show" class="w-3.5 h-3.5 rounded accent-pink-500">
                        Tampilkan password
                    </label>
                    <button type="button"
                        onclick="Swal.fire({title:'Reset Password?',html:'Password <strong>{{ $karyawan->nama_lengkap }}</strong> akan direset.',icon:'warning',showCancelButton:true,confirmButtonColor:'#f97316',cancelButtonColor:'#6b7280',confirmButtonText:'Ya, Reset',cancelButtonText:'Batal',reverseButtons:true}).then(r=>{if(r.isConfirmed)this.closest('form').submit()})"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white text-xs font-medium py-2.5 rounded-xl transition-colors duration-150">
                        Reset Password
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>

    {{-- ===== KOLOM KANAN ===== --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Riwayat Absensi --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 bg-gradient-to-br from-pink-100 to-pink-50 rounded-xl flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <h3 class="font-medium text-gray-900 text-sm">Absensi Terakhir</h3>
                </div>
                <a href="{{ route('admin.absensi.index', ['karyawan_id' => $karyawan->id]) }}"
                    class="text-xs text-pink-500 hover:text-pink-600 font-medium flex items-center gap-1 transition-colors duration-150">
                    Lihat semua
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-xs text-gray-600 uppercase tracking-wider">
                            <th class="px-5 py-3 text-left font-semibold">Tanggal</th>
                            <th class="px-5 py-3 text-left font-semibold">Masuk</th>
                            <th class="px-5 py-3 text-left font-semibold">Keluar</th>
                            <th class="px-5 py-3 text-left font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($karyawan->absensi->take(10) as $abs)
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            <td class="px-5 py-3 text-xs text-gray-700">{{ $abs->tanggal->format('d/m/Y') }}</td>
                            <td class="px-5 py-3 font-mono text-xs text-gray-800">{{ $abs->waktu_masuk?->format('H:i') ?? '—' }}</td>
                            <td class="px-5 py-3 font-mono text-xs text-gray-800">{{ $abs->waktu_keluar?->format('H:i') ?? '—' }}</td>
                            <td class="px-5 py-3">
                                @php
                                $badgeClass = match($abs->status) {
                                    'hadir'     => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/50',
                                    'terlambat' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/50',
                                    'izin'      => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/50',
                                    'alpha'     => 'bg-red-50 text-red-700 ring-1 ring-red-200/50',
                                    default     => 'bg-gray-100 text-gray-600',
                                };
                                @endphp
                                <span class="text-xs px-2.5 py-1 rounded-lg font-semibold {{ $badgeClass }}">{{ ucfirst($abs->status) }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center">
                                <div class="flex flex-col items-center gap-2 text-gray-500">
                                    <svg class="w-10 h-10 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    <span class="text-xs text-gray-500">Belum ada data absensi</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Riwayat Izin --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center gap-2">
                <div class="w-7 h-7 bg-gradient-to-br from-blue-100 to-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="font-medium text-gray-900 text-sm">Riwayat Izin</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-xs text-gray-600 uppercase tracking-wider">
                            <th class="px-5 py-3 text-left font-semibold">Jenis</th>
                            <th class="px-5 py-3 text-left font-semibold">Tanggal</th>
                            <th class="px-5 py-3 text-left font-semibold hidden sm:table-cell">Durasi</th>
                            <th class="px-5 py-3 text-left font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($karyawan->izin->take(10) as $iz)
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            <td class="px-5 py-3 text-xs capitalize text-gray-700">{{ str_replace('_', ' ', $iz->jenis) }}</td>
                            <td class="px-5 py-3 text-xs text-gray-700">{{ $iz->tanggal_mulai->format('d/m/Y') }}</td>
                            <td class="px-5 py-3 text-xs text-gray-600 hidden sm:table-cell">{{ $iz->durasiHari() }} hari</td>
                            <td class="px-5 py-3">
                                @php
                                $badgeClass = match($iz->status) {
                                    'pending'   => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/50',
                                    'disetujui' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/50',
                                    'ditolak'   => 'bg-red-50 text-red-700 ring-1 ring-red-200/50',
                                    default     => 'bg-gray-100 text-gray-600',
                                };
                                @endphp
                                <span class="text-xs px-2.5 py-1 rounded-lg font-semibold {{ $badgeClass }}">{{ ucfirst($iz->status) }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center">
                                <div class="flex flex-col items-center gap-2 text-gray-500">
                                    <svg class="w-10 h-10 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span class="text-xs text-gray-500">Belum ada riwayat izin</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
