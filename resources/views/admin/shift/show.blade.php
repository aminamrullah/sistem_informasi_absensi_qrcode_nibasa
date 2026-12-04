@extends('layouts.app')
@section('title', 'Detail Shift - ' . $shift->nama_shift)
@section('content')

{{-- Breadcrumb --}}
<nav class="flex items-center gap-1.5 text-sm text-gray-500 mb-6">
    <a href="{{ route('admin.shift.index') }}" class="hover:text-pink-500 transition-colors duration-150">Shift</a>
    <svg class="w-4 h-4 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <span class="text-gray-900 font-medium">{{ $shift->nama_shift }}</span>
</nav>

<div class="max-w-lg">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        {{-- Top accent bar --}}
        @if($shift->is_active)
            <div class="h-1 bg-gradient-to-r from-pink-500 to-pink-600"></div>
        @else
            <div class="h-1 bg-gray-300"></div>
        @endif

        <div class="p-6">
            {{-- Title row --}}
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center {{ $shift->is_active ? 'bg-gradient-to-br from-pink-100 to-pink-50' : 'bg-gray-100' }}">
                        <svg class="w-5 h-5 {{ $shift->is_active ? 'text-pink-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-900">{{ $shift->nama_shift }}</h2>
                </div>
                @if($shift->is_active)
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-pink-50 text-pink-700 ring-1 ring-pink-200/50">Aktif</span>
                @else
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-gray-100 text-gray-500">Nonaktif</span>
                @endif
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-3 gap-4 mb-6">
                <div class="bg-pink-50/30 rounded-xl p-4 text-center">
                    <div class="text-xs text-gray-500 mb-1">Jam Masuk</div>
                    <div class="font-mono font-bold text-xl text-gray-900">{{ \Carbon\Carbon::parse($shift->jam_masuk)->format('H:i') }}</div>
                </div>
                <div class="bg-pink-50/30 rounded-xl p-4 text-center">
                    <div class="text-xs text-gray-500 mb-1">Jam Keluar</div>
                    <div class="font-mono font-bold text-xl text-gray-900">{{ \Carbon\Carbon::parse($shift->jam_keluar)->format('H:i') }}</div>
                </div>
                <div class="bg-pink-50/30 rounded-xl p-4 text-center">
                    <div class="text-xs text-gray-500 mb-1">Toleransi</div>
                    <div class="font-bold text-xl text-gray-900">{{ $shift->toleransi_terlambat_menit }}<span class="text-sm font-normal text-gray-500">m</span></div>
                </div>
            </div>

            {{-- Durasi info --}}
            @php
                $masuk = \Carbon\Carbon::parse($shift->jam_masuk);
                $keluar = \Carbon\Carbon::parse($shift->jam_keluar);
                $durasiMenit = $masuk->diffInMinutes($keluar);
                $durasiJam = intdiv($durasiMenit, 60);
                $durasiSisa = $durasiMenit % 60;
            @endphp
            <div class="bg-pink-50 border border-pink-100 rounded-xl p-4 flex items-center gap-3 mb-6">
                <svg class="w-5 h-5 text-pink-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-sm text-pink-700">
                    Total durasi kerja: <strong>{{ $durasiJam }} jam{{ $durasiSisa > 0 ? " $durasiSisa menit" : '' }}</strong> per hari
                </span>
            </div>

            {{-- Action buttons --}}
            <div class="flex gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('admin.shift.edit', $shift) }}"
                    class="flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-pink-500/25 transition-all duration-200 hover:-translate-y-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit Shift
                </a>
                <a href="{{ route('admin.shift.index') }}"
                    class="flex-1 inline-flex items-center justify-center gap-1.5 bg-white border border-pink-200 hover:bg-pink-50 text-pink-600 py-2.5 rounded-xl text-sm font-semibold transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
