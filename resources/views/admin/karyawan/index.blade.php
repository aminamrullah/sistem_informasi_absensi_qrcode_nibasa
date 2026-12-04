@extends('layouts.app')
@section('title', 'Karyawan & Guru')
@section('content')

{{-- Toolbar --}}
<div class="flex flex-col sm:flex-row gap-3 mb-6">
    <form class="flex flex-1 gap-2 flex-wrap" method="GET">
        <div class="relative flex-1 min-w-[180px]">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari nama / NIK..."
                class="w-full pl-9 pr-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50/50
                       focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
        </div>
        <select name="jabatan"
            class="border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
            <option value="">Semua Jabatan</option>
            <option value="pimpinan" {{ request('jabatan') === 'pimpinan' ? 'selected' : '' }}>Pimpinan (Kepala Sekolah)</option>
            <option value="guru" {{ request('jabatan') === 'guru' ? 'selected' : '' }}>Guru</option>
            <option value="karyawan" {{ request('jabatan') === 'karyawan' ? 'selected' : '' }}>Karyawan</option>
            <option value="admin" {{ request('jabatan') === 'admin' ? 'selected' : '' }}>Admin</option>
        </select>
        <button type="submit"
            class="bg-pink-50 hover:bg-pink-100 text-pink-700 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
            </svg>
            Filter
        </button>
        @if(request('search') || request('jabatan'))
            <a href="{{ route('admin.karyawan.index') }}"
                class="bg-white border border-pink-200 hover:bg-pink-50 text-pink-600 px-3 py-3 rounded-xl text-sm font-semibold transition-all duration-200">
                Reset
            </a>
        @endif
    </form>
    <a href="{{ route('admin.karyawan.create') }}"
        class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white px-4 py-3 rounded-xl
               text-sm font-semibold shadow-lg shadow-pink-500/25 transition-all duration-200 whitespace-nowrap hover:-translate-y-0.5">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        Tambah Karyawan
    </a>
</div>

{{-- Table --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[640px]">
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr class="text-xs text-gray-600 uppercase tracking-wider">
                    <th class="px-4 md:px-6 py-3.5 text-left font-semibold">Nama</th>
                    <th class="px-4 md:px-6 py-3.5 text-left font-semibold">NIK</th>
                    <th class="px-4 md:px-6 py-3.5 text-left font-semibold">Jabatan</th>
                    <th class="px-4 md:px-6 py-3.5 text-left font-semibold hidden md:table-cell">Divisi</th>
                    <th class="px-4 md:px-6 py-3.5 text-left font-semibold">Status</th>
                    <th class="px-4 md:px-6 py-3.5 text-left font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($karyawan as $k)
                <tr class="hover:bg-gray-50 transition-colors duration-200">
                    <td class="px-4 md:px-6 py-4">
                        <div class="flex items-center gap-3">
                            @php
                                $avatarClass = match($k->jabatan) {
                                    'pimpinan' => 'bg-amber-100 text-amber-800 ring-1 ring-amber-300',
                                    'guru'  => 'bg-blue-100 text-blue-700',
                                    'admin' => 'bg-purple-100 text-purple-700',
                                    default => 'bg-gradient-to-br from-pink-200 to-pink-100 text-pink-600',
                                };
                            @endphp
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 font-bold text-sm {{ $avatarClass }} overflow-hidden">
                                @if($k->foto_url)
                                    <img src="{{ $k->foto_url }}" alt="{{ $k->nama_lengkap }}" class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr($k->nama_lengkap, 0, 1)) }}
                                @endif
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">{{ $k->nama_lengkap }}</div>
                                @if($k->user)
                                    <div class="text-xs text-gray-500">{{ $k->user->email }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-4 md:px-6 py-4">
                        <span class="font-mono text-xs bg-pink-50 px-2.5 py-1 rounded-lg text-pink-600 ring-1 ring-pink-100">{{ $k->nik }}</span>
                    </td>
                    <td class="px-4 md:px-6 py-4">
                        @php
                            $jabatanColor = match($k->jabatan) {
                                'pimpinan' => 'bg-amber-50 text-amber-800 ring-1 ring-amber-300',
                                'guru'  => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/50',
                                'admin' => 'bg-purple-50 text-purple-700 ring-1 ring-purple-200/50',
                                default => 'bg-gray-100 text-gray-600 ring-1 ring-gray-200/50',
                            };
                        @endphp
                        <span class="rounded-lg px-2.5 py-1 text-xs font-semibold {{ $jabatanColor }}">
                            {{ $k->jabatan === 'pimpinan' ? 'Pimpinan' : ucfirst($k->jabatan) }}
                        </span>
                    </td>
                    <td class="px-4 md:px-6 py-4 text-gray-700 text-sm hidden md:table-cell">{{ $k->divisi ?? '—' }}</td>
                    <td class="px-4 md:px-6 py-4">
                        @if($k->status === 'aktif')
                            <span class="rounded-lg px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/50">Aktif</span>
                        @else
                            <span class="rounded-lg px-2.5 py-1 text-xs font-semibold bg-red-50 text-red-700 ring-1 ring-red-200/50">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-4 md:px-6 py-4">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <a href="{{ route('admin.karyawan.show', $k) }}"
                                class="inline-flex items-center gap-1 text-xs text-blue-700 hover:bg-blue-50 px-2 py-1.5 rounded-lg font-medium transition-colors duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                
                            </a>
                            <!-- <a href="{{ route('admin.karyawan.kartu-qr', $k) }}" target="_blank"
                                class="inline-flex items-center gap-1 text-xs text-amber-700 hover:bg-amber-50 px-2 py-1.5 rounded-lg font-medium transition-colors duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                </svg>
                                QR
                            </a> -->
                            <a href="{{ route('admin.karyawan.edit', $k) }}"
                                class="inline-flex items-center gap-1 text-xs text-pink-600 hover:bg-pink-50 px-2 py-1.5 rounded-lg font-medium transition-colors duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                
                            </a>
                            <form method="POST" action="{{ route('admin.karyawan.destroy', $k) }}"
                                onsubmit="return confirmDelete(this, '{{ $k->nama_lengkap }}')">
                                @csrf @method('DELETE')
                                <button class="inline-flex items-center gap-1 text-xs text-red-700 hover:bg-red-50 px-2 py-1.5 rounded-lg font-medium transition-colors duration-200">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-16 h-16 bg-pink-50 rounded-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Tidak ada data karyawan</p>
                                <p class="text-xs text-gray-500 mt-1">Coba ubah filter atau tambah karyawan baru</p>
                            </div>
                            <a href="{{ route('admin.karyawan.create') }}"
                                class="mt-2 inline-flex items-center gap-2 bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-pink-500/25 transition-all duration-200 hover:-translate-y-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                Tambah Karyawan
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($karyawan->hasPages())
        <div class="px-4 md:px-6 py-4 border-t border-gray-200">
            {{ $karyawan->links() }}
        </div>
    @endif
</div>

@endsection
