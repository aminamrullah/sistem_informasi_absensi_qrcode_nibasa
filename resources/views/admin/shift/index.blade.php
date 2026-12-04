@extends('layouts.app')
@section('title', 'Shift Kerja')
@section('content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div>
        <p class="text-sm text-gray-500 mt-0.5">{{ $shifts->count() }} shift terdaftar</p>
    </div>
    <a href="{{ route('admin.shift.create') }}"
        class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white px-4 py-2
               rounded-xl text-sm font-semibold shadow-lg shadow-pink-500/25 transition-all duration-200 hover:-translate-y-0.5">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        Tambah Shift
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($shifts as $shift)
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        {{-- Top accent --}}
        @if($shift->is_active)
            <div class="h-0.5 bg-gradient-to-r from-pink-500 to-pink-600"></div>
        @else
            <div class="h-0.5 bg-gray-200"></div>
        @endif

        <div class="p-5">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h3 class="font-semibold text-gray-900 text-base">{{ $shift->nama_shift }}</h3>
                    @if($shift->is_active)
                        <span class="inline-block mt-1.5 text-xs px-2.5 py-1 rounded-lg font-semibold bg-pink-50 text-pink-700 ring-1 ring-pink-200/50">Aktif</span>
                    @else
                        <span class="inline-block mt-1.5 text-xs px-2.5 py-1 rounded-lg font-semibold bg-gray-100 text-gray-500">Nonaktif</span>
                    @endif
                </div>
                <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 {{ $shift->is_active ? 'bg-gradient-to-br from-pink-100 to-pink-50' : 'bg-gray-50' }}">
                    <svg class="w-4 h-4 {{ $shift->is_active ? 'text-pink-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>

            <div class="space-y-2 mb-4">
                <div class="flex items-center justify-between py-2 px-3 bg-pink-50/30 rounded-lg">
                    <span class="text-xs text-gray-500 font-medium">Jam Masuk</span>
                    <span class="font-mono font-semibold text-gray-900 text-sm">
                        {{ \Carbon\Carbon::parse($shift->jam_masuk)->format('H:i') }}
                    </span>
                </div>
                <div class="flex items-center justify-between py-2 px-3 bg-pink-50/30 rounded-lg">
                    <span class="text-xs text-gray-500 font-medium">Jam Keluar</span>
                    <span class="font-mono font-semibold text-gray-900 text-sm">
                        {{ \Carbon\Carbon::parse($shift->jam_keluar)->format('H:i') }}
                    </span>
                </div>
                <div class="flex items-center justify-between py-2 px-3 bg-amber-50 rounded-lg">
                    <span class="text-xs text-amber-600 font-medium">Toleransi</span>
                    <span class="font-semibold text-amber-700 text-sm">{{ $shift->toleransi_terlambat_menit }} menit</span>
                </div>
            </div>

            <div class="flex gap-2 pt-3 border-t border-gray-200">
                <a href="{{ route('admin.shift.edit', $shift) }}"
                    class="flex-1 text-center text-xs bg-white border border-pink-200 hover:bg-pink-50 text-pink-600 px-3 py-2 rounded-xl font-semibold transition-colors duration-150">
                    Edit
                </a>
                <form method="POST" action="{{ route('admin.shift.destroy', $shift) }}"
                    onsubmit="return confirmDelete(this, '{{ $shift->nama_shift }}')">
                    @csrf @method('DELETE')
                    <button class="text-xs bg-red-50 hover:bg-red-100 text-red-700 px-3 py-2 rounded-xl font-medium transition-colors duration-150">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full">
        <div class="bg-pink-50 rounded-2xl border border-dashed border-pink-200 p-12 text-center">
            <svg class="w-12 h-12 mx-auto text-pink-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-gray-600 font-medium">Belum ada shift</p>
            <p class="text-sm text-gray-500 mt-1 mb-4">Tambahkan shift kerja untuk mulai mencatat absensi</p>
            <a href="{{ route('admin.shift.create') }}"
                class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white px-4 py-2 rounded-xl text-sm font-semibold shadow-lg shadow-pink-500/25 transition-all duration-200 hover:-translate-y-0.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Tambah Shift Pertama
            </a>
        </div>
    </div>
    @endforelse
</div>

@endsection
