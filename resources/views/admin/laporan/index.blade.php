@extends('layouts.app')
@section('title', 'Laporan Absensi')
@section('content')

{{-- Breadcrumb --}}
<nav class="flex items-center gap-1.5 text-sm text-gray-500 mb-6">
    <a href="{{ route('admin.dashboard') }}" class="hover:text-pink-500 transition-colors duration-150">Dashboard</a>
    <svg class="w-4 h-4 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <span class="text-gray-900 font-medium">Laporan Absensi</span>
</nav>

{{-- Filter Card --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 mb-6">
    <form class="flex flex-wrap gap-4 items-end" method="GET">
        <div class="flex-1 min-w-[120px]">
            <label class="block text-xs font-medium text-gray-600 uppercase tracking-wider mb-1.5">Bulan</label>
            <select name="bulan"
                class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
                @foreach(range(1,12) as $b)
                <option value="{{ $b }}" {{ $bulan == $b ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::createFromDate(null, $b, 1)->translatedFormat('F') }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="min-w-[90px]">
            <label class="block text-xs font-medium text-gray-600 uppercase tracking-wider mb-1.5">Tahun</label>
            <select name="tahun"
                class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
                @foreach(range(now()->year - 1, now()->year + 1) as $y)
                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex-1 min-w-[160px]">
            <label class="block text-xs font-medium text-gray-600 uppercase tracking-wider mb-1.5">Karyawan</label>
            <select name="karyawan_id"
                class="select2-search w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200" data-placeholder="Cari karyawan / guru...">
                <option value="">Semua Karyawan</option>
                @foreach($karyawan as $k)
                <option value="{{ $k->id }}" {{ request('karyawan_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_lengkap }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2 flex-wrap">
            <button type="submit"
                class="bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-pink-500/25 transition-all duration-200 hover:-translate-y-0.5">
                Tampilkan
            </button>
            <!-- <a href="{{ route('admin.laporan.pdf', request()->all()) }}" target="_blank"
                class="inline-flex items-center gap-2 bg-gradient-to-r from-red-500 to-red-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-red-500/25 transition-all duration-200 hover:-translate-y-0.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                PDF
            </a> -->
            <a href="{{ route('admin.laporan.excel', request()->all()) }}"
                class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-pink-500/25 transition-all duration-200 hover:-translate-y-0.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Excel
            </a>
        </div>
    </form>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-gradient-to-br from-emerald-100 to-emerald-50 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <div class="text-2xl font-bold text-gray-900">{{ $totalHadir }}</div>
            <div class="text-xs text-gray-500 font-medium">Hadir</div>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-gradient-to-br from-amber-100 to-amber-50 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <div class="text-2xl font-bold text-gray-900">{{ $totalTerlambat }}</div>
            <div class="text-xs text-gray-500 font-medium">Terlambat</div>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-gradient-to-br from-blue-100 to-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div>
            <div class="text-2xl font-bold text-gray-900">{{ $totalIzin }}</div>
            <div class="text-xs text-gray-500 font-medium">Izin</div>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-gradient-to-br from-red-100 to-red-50 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </div>
        <div>
            <div class="text-2xl font-bold text-gray-900">{{ $totalAlpha }}</div>
            <div class="text-xs text-gray-500 font-medium">Alpha</div>
        </div>
    </div>
</div>

{{-- Table --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <div>
            <h2 class="font-semibold text-gray-900">Detail Laporan</h2>
            <p class="text-xs text-gray-500 mt-0.5">
                {{ \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y') }}
            </p>
        </div>
        <span class="text-xs text-gray-500">{{ $absensi->total() }} records</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[700px]">
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Nama</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Jabatan</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Shift</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Masuk</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Keluar</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Durasi</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($absensi as $abs)
                <tr class="hover:bg-gray-50 transition-colors duration-200">
                    <td class="px-6 py-3.5 text-xs text-gray-700">{{ $abs->tanggal->format('d/m/Y') }}</td>
                    <td class="px-6 py-3.5 font-medium text-gray-900">{{ $abs->karyawan->nama_lengkap }}</td>
                    <td class="px-6 py-3.5 text-gray-600 capitalize text-xs">{{ $abs->karyawan->jabatan }}</td>
                    <td class="px-6 py-3.5 text-gray-700 text-xs">{{ $abs->shift?->nama_shift ?? '-' }}</td>
                    <td class="px-6 py-3.5 font-mono text-xs text-gray-800">{{ $abs->waktu_masuk?->format('H:i') ?? '-' }}</td>
                    <td class="px-6 py-3.5 font-mono text-xs text-gray-800">{{ $abs->waktu_keluar?->format('H:i') ?? '-' }}</td>
                    <td class="px-6 py-3.5 text-xs text-gray-700">
                        @if($abs->durasi_menit) {{ intdiv($abs->durasi_menit,60) }}j {{ $abs->durasi_menit % 60 }}m @else - @endif
                    </td>
                    <td class="px-6 py-3.5">
                        @php $c = match($abs->status) {
                            'hadir'     => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/50',
                            'terlambat' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/50',
                            'izin'      => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/50',
                            'alpha'     => 'bg-red-50 text-red-700 ring-1 ring-red-200/50',
                            default     => 'bg-gray-100 text-gray-600',
                        }; @endphp
                        <span class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ $c }}">{{ ucfirst($abs->status) }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center gap-3 text-gray-500">
                            <svg class="w-12 h-12 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            <p class="text-sm font-medium">Tidak ada data untuk periode ini</p>
                            <p class="text-xs">Coba pilih bulan atau tahun yang berbeda</p>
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
