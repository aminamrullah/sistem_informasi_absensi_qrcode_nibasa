@extends('layouts.app')
@section('title', 'Data Absensi')
@section('content')

{{-- Breadcrumb --}}
<nav class="flex items-center gap-1.5 text-sm text-gray-500 mb-6">
    <a href="{{ route('admin.dashboard') }}" class="hover:text-pink-600 transition-colors duration-200">Dashboard</a>
    <svg class="w-4 h-4 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <span class="text-gray-900 font-medium">Data Absensi</span>
</nav>

{{-- Filter --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 mb-6">
    <form class="flex flex-wrap gap-4 items-end" method="GET">
        <div class="flex-1 min-w-[140px]">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Tanggal</label>
            <input type="date" name="tanggal" value="{{ request('tanggal', today()->format('Y-m-d')) }}"
                class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
        </div>
        <div class="flex-1 min-w-[130px]">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Status</label>
            <select name="status"
                class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
                <option value="">Semua Status</option>
                <option value="hadir" {{ request('status') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                <option value="terlambat" {{ request('status') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                <option value="izin" {{ request('status') === 'izin' ? 'selected' : '' }}>Izin</option>
                <option value="alpha" {{ request('status') === 'alpha' ? 'selected' : '' }}>Alpha</option>
            </select>
        </div>
        <div class="flex-1 min-w-[160px]">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Karyawan</label>
            <select name="karyawan_id"
                class="select2-search w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200" data-placeholder="Cari karyawan / guru...">
                <option value="">Semua Karyawan</option>
                @foreach($karyawan as $k)
                <option value="{{ $k->id }}" {{ request('karyawan_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_lengkap }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit"
                class="bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white px-4 py-3 rounded-xl text-sm font-semibold shadow-lg shadow-pink-500/25 transition-all duration-200 hover:-translate-y-0.5">
                Filter
            </button>
            <a href="{{ route('admin.absensi.index') }}"
                class="bg-white border border-pink-200 hover:bg-pink-50 text-pink-600 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200">
                Reset
            </a>
        </div>
    </form>
</div>

{{-- Table --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <h2 class="font-semibold text-gray-900">Rekap Absensi</h2>
        <span class="text-xs text-gray-500">{{ $absensi->total() }} data</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[700px]">
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Nama</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Shift</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Masuk</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Keluar</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Durasi</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Status</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($absensi as $abs)
                <tr class="hover:bg-gray-50 transition-colors duration-200">
                    <td class="px-6 py-3.5 text-gray-700 text-xs">{{ $abs->tanggal->format('d/m/Y') }}</td>
                    <td class="px-6 py-3.5">
                        <div class="font-medium text-gray-900">{{ $abs->karyawan->nama_lengkap }}</div>
                        <div class="text-xs text-gray-500 capitalize">{{ $abs->karyawan->jabatan }}</div>
                    </td>
                    <td class="px-6 py-3.5 text-gray-700 text-xs">{{ $abs->shift?->nama_shift ?? '-' }}</td>
                    <td class="px-6 py-3.5 font-mono text-xs text-gray-800">{{ $abs->waktu_masuk?->format('H:i:s') ?? '-' }}</td>
                    <td class="px-6 py-3.5 font-mono text-xs text-gray-800">{{ $abs->waktu_keluar?->format('H:i:s') ?? '-' }}</td>
                    <td class="px-6 py-3.5 text-xs text-gray-700">
                        @if($abs->durasi_menit)
                            <span class="font-mono">{{ intdiv($abs->durasi_menit, 60) }}j {{ $abs->durasi_menit % 60 }}m</span>
                        @else -
                        @endif
                    </td>
                    <td class="px-6 py-3.5">
                        @php $c = match($abs->status) {
                            'hadir'     => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/50',
                            'terlambat' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/50',
                            'izin'      => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/50',
                            'alpha'     => 'bg-red-50 text-red-700 ring-1 ring-red-200/50',
                            default     => 'bg-gray-100 text-gray-600 ring-1 ring-gray-200/50',
                        }; @endphp
                        <span class="rounded-lg px-2.5 py-1 text-xs font-semibold {{ $c }}">
                            {{ ucfirst($abs->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-3.5">
                        <a href="{{ route('admin.absensi.edit', $abs) }}"
                            class="inline-flex items-center gap-1.5 text-xs bg-white border border-pink-200 hover:bg-pink-50 text-pink-600 px-3 py-1.5 rounded-xl font-semibold transition-all duration-200 hover:shadow-md">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Edit
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-16 h-16 bg-pink-50 rounded-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            <p class="text-sm font-medium text-gray-500">Tidak ada data absensi</p>
                            <p class="text-xs text-gray-500">Coba ubah filter tanggal atau karyawan</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($absensi->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $absensi->links() }}
        </div>
    @endif
</div>

@endsection