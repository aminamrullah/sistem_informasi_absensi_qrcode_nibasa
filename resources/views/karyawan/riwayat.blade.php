@extends('layouts.app')
@section('title', 'Riwayat Absensi')
@section('content')

{{-- Filter --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 md:p-5 mb-6">
    <form class="flex flex-wrap gap-3 items-end" method="GET">
        <div class="flex-1 min-w-[120px]">
            <label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1.5">Bulan</label>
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
            <label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1.5">Tahun</label>
            <select name="tahun"
                class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
                @foreach(range(now()->year - 1, now()->year + 1) as $y)
                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit"
            class="bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white font-semibold px-4 py-2.5 rounded-xl text-sm shadow-lg shadow-pink-500/25 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
            Tampilkan
        </button>
    </form>
</div>

{{-- Table --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="px-4 md:px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <div>
            <h2 class="font-semibold text-gray-900">Rekap Absensi</h2>
            <p class="text-xs text-gray-500 mt-0.5">
                {{ \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y') }}
                - {{ $absensi->total() }} records
            </p>
        </div>
        @php
            $hadir     = $absensi->where('status', 'hadir')->count() + $absensi->where('status', 'terlambat')->count();
            $terlambat = $absensi->where('status', 'terlambat')->count();
            $alpha     = $absensi->where('status', 'alpha')->count();
        @endphp
        <div class="hidden sm:flex gap-2 text-xs">
            <span class="bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-lg font-semibold ring-1 ring-emerald-200/50">{{ $hadir }} Hadir</span>
            @if($terlambat > 0)
                <span class="bg-amber-50 text-amber-700 px-2.5 py-1 rounded-lg font-semibold ring-1 ring-amber-200/50">{{ $terlambat }} Terlambat</span>
            @endif
            @if($alpha > 0)
                <span class="bg-red-50 text-red-700 px-2.5 py-1 rounded-lg font-semibold ring-1 ring-red-200/50">{{ $alpha }} Alpha</span>
            @endif
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[500px]">
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr class="text-xs text-gray-600 uppercase tracking-wider">
                    <th class="px-4 md:px-6 py-3.5 text-left font-semibold">Tanggal</th>
                    <th class="px-4 md:px-6 py-3.5 text-left font-semibold hidden sm:table-cell">Hari</th>
                    <th class="px-4 md:px-6 py-3.5 text-left font-semibold hidden md:table-cell">Shift</th>
                    <th class="px-4 md:px-6 py-3.5 text-left font-semibold">Masuk</th>
                    <th class="px-4 md:px-6 py-3.5 text-left font-semibold">Keluar</th>
                    <th class="px-4 md:px-6 py-3.5 text-left font-semibold hidden sm:table-cell">Durasi</th>
                    <th class="px-4 md:px-6 py-3.5 text-left font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($absensi as $abs)
                <tr class="hover:bg-gray-50 transition-colors duration-200">
                    <td class="px-4 md:px-6 py-3.5 font-medium text-gray-700 text-xs">
                        {{ $abs->tanggal->format('d/m/Y') }}
                    </td>
                    <td class="px-4 md:px-6 py-3.5 text-gray-700 text-xs capitalize hidden sm:table-cell">
                        {{ $abs->tanggal->translatedFormat('l') }}
                    </td>
                    <td class="px-4 md:px-6 py-3.5 text-gray-700 text-xs hidden md:table-cell">
                        {{ $abs->shift?->nama_shift ?? '-' }}
                    </td>
                    <td class="px-4 md:px-6 py-3.5 font-mono text-xs text-gray-800">
                        {{ $abs->waktu_masuk?->format('H:i:s') ?? '-' }}
                    </td>
                    <td class="px-4 md:px-6 py-3.5 font-mono text-xs text-gray-800">
                        {{ $abs->waktu_keluar?->format('H:i:s') ?? '-' }}
                    </td>
                    <td class="px-4 md:px-6 py-3.5 text-xs text-gray-700 hidden sm:table-cell">
                        @if($abs->durasi_menit)
                            {{ intdiv($abs->durasi_menit, 60) }}j {{ $abs->durasi_menit % 60 }}m
                        @else - @endif
                    </td>
                    <td class="px-4 md:px-6 py-3.5">
                        @php $c = match($abs->status) {
                            'hadir'     => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/50',
                            'terlambat' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/50',
                            'izin'      => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/50',
                            'alpha'     => 'bg-red-50 text-red-700 ring-1 ring-red-200/50',
                            default     => 'bg-gray-100 text-gray-600',
                        }; @endphp
                        <span class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ $c }}">
                            {{ ucfirst($abs->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center gap-3 text-gray-500">
                            <svg class="w-12 h-12 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <p class="text-sm font-medium text-gray-500">Tidak ada data absensi untuk periode ini</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($absensi->hasPages())
        <div class="px-4 md:px-6 py-4 border-t border-gray-200">
            {{ $absensi->links() }}
        </div>
    @endif
</div>

@endsection
