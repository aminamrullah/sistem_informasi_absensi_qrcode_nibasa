@extends('layouts.app')
@section('title', 'Detail Pengajuan Izin')
@section('content')

{{-- Breadcrumb --}}
<nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
    <a href="{{ route('karyawan.izin.index') }}" class="text-pink-500 hover:text-pink-600 transition-colors duration-150">Izin Saya</a>
    <svg class="w-4 h-4 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <span class="text-gray-900 font-medium">Detail Pengajuan</span>
</nav>

@php
$statusColor = match($izin->status) {
    'pending'   => ['bg' => 'bg-amber-50',   'border' => 'border-amber-200', 'text' => 'text-amber-700',   'bar' => 'bg-amber-500'],
    'disetujui' => ['bg' => 'bg-emerald-50', 'border' => 'border-emerald-200','text' => 'text-emerald-700', 'bar' => 'bg-emerald-500'],
    'ditolak'   => ['bg' => 'bg-red-50',     'border' => 'border-red-200',   'text' => 'text-red-700',     'bar' => 'bg-red-500'],
    default     => ['bg' => 'bg-gray-50',    'border' => 'border-gray-200',  'text' => 'text-gray-700',    'bar' => 'bg-gray-400'],
};
@endphp

<div class="max-w-lg">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        {{-- Status bar accent --}}
        <div class="h-1 {{ $statusColor['bar'] }}"></div>

        {{-- Header --}}
        <div class="px-6 py-5 border-b border-gray-200">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="font-semibold text-gray-900 text-lg capitalize">
                        {{ str_replace('_', ' ', $izin->jenis) }}
                    </h2>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Diajukan {{ $izin->created_at->translatedFormat('d F Y, H:i') }} WIB
                    </p>
                </div>
                <span class="flex-shrink-0 px-2.5 py-1 rounded-lg text-xs font-semibold {{ $statusColor['bg'] }} {{ $statusColor['text'] }} ring-1 ring-{{ $izin->status === 'pending' ? 'amber' : ($izin->status === 'disetujui' ? 'emerald' : 'red') }}-200/50">
                    @if($izin->status === 'pending')
                        Menunggu
                    @elseif($izin->status === 'disetujui')
                        Disetujui
                    @else
                        Ditolak
                    @endif
                </span>
            </div>
        </div>

        {{-- Detail info --}}
        <div class="p-6 space-y-5">

            {{-- Periode --}}
            <div>
                <div class="text-xs text-gray-600 uppercase font-medium tracking-wide mb-2">Periode Izin</div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-gray-50 rounded-xl p-3">
                        <div class="text-xs text-gray-500 mb-1">Mulai</div>
                        <div class="font-medium text-gray-900 text-sm">{{ $izin->tanggal_mulai->translatedFormat('d F Y') }}</div>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-3">
                        <div class="text-xs text-gray-500 mb-1">Selesai</div>
                        <div class="font-medium text-gray-900 text-sm">{{ $izin->tanggal_selesai->translatedFormat('d F Y') }}</div>
                    </div>
                </div>
                <div class="mt-2 flex items-center gap-1.5 text-xs text-gray-500">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Total durasi: <strong class="text-gray-700">{{ $izin->durasiHari() }} hari</strong>
                </div>
            </div>

            {{-- Keterangan --}}
            @if($izin->keterangan)
            <div>
                <div class="text-xs text-gray-600 uppercase font-medium tracking-wide mb-2">Keterangan</div>
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 text-sm text-gray-700 leading-relaxed">
                    {{ $izin->keterangan }}
                </div>
            </div>
            @endif

            {{-- Lampiran --}}
            @if($izin->file_lampiran)
            <div>
                <div class="text-xs text-gray-600 uppercase font-medium tracking-wide mb-2">Lampiran</div>
                <a href="{{ Storage::url($izin->file_lampiran) }}" target="_blank"
                    class="inline-flex items-center gap-2.5 px-4 py-3 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 rounded-xl text-sm font-medium transition-colors duration-150 group">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                    <span>Lihat File Lampiran</span>
                    <svg class="w-3.5 h-3.5 opacity-50 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>
            @endif

            {{-- Keputusan admin --}}
            @if(!$izin->isPending())
            <div class="pt-4 border-t border-gray-200">
                <div class="text-xs text-gray-600 uppercase font-medium tracking-wide mb-3">Keputusan Admin</div>
                <div class="{{ $statusColor['bg'] }} {{ $statusColor['border'] }} border rounded-xl p-4">
                    <div class="flex items-center gap-3">
                        @if($izin->status === 'disetujui')
                        <div class="w-9 h-9 bg-emerald-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        @else
                        <div class="w-9 h-9 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        @endif
                        <div>
                            <div class="font-medium text-sm {{ $statusColor['text'] }}">
                                {{ $izin->status === 'disetujui' ? 'Izin Disetujui' : 'Izin Ditolak' }}
                            </div>
                            <div class="text-xs text-gray-500 mt-0.5">
                                oleh <span class="font-medium">{{ $izin->approvedBy?->name ?? 'Admin' }}</span>
                                - {{ $izin->approved_at?->translatedFormat('d F Y, H:i') }}
                            </div>
                        </div>
                    </div>
                    @if($izin->catatan_admin)
                    <div class="mt-3 pt-3 border-t {{ $statusColor['border'] }}">
                        <div class="text-xs text-gray-500 mb-1">Catatan admin:</div>
                        <p class="text-sm {{ $statusColor['text'] }}">{{ $izin->catatan_admin }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @else
            {{-- Status pending info --}}
            <div class="pt-4 border-t border-gray-200">
                <div class="bg-amber-50 border border-amber-100 rounded-xl p-4 flex items-start gap-3">
                    <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>
                        <div class="text-sm font-medium text-amber-700">Menunggu persetujuan admin</div>
                        <div class="text-xs text-amber-600 mt-0.5">Pengajuan Anda sedang dalam proses review. Mohon tunggu konfirmasi dari admin.</div>
                    </div>
                </div>
            </div>
            @endif

        </div>

        {{-- Footer --}}
        <div class="px-6 py-4 border-t border-gray-200">
            <a href="{{ route('karyawan.izin.index') }}"
                class="inline-flex items-center gap-1.5 text-sm text-pink-500 hover:text-pink-600 font-medium transition-colors duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke daftar izin
            </a>
        </div>
    </div>
</div>

@endsection
