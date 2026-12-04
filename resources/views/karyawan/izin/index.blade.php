@extends('layouts.app')
@section('title', 'Izin & Cuti Saya')
@section('content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <p class="text-sm text-gray-500">Riwayat pengajuan izin Anda</p>
    <a href="{{ route('karyawan.izin.create') }}"
        class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white px-4 py-2.5
               rounded-xl text-sm font-semibold shadow-lg shadow-pink-500/25 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        Ajukan Izin / Cuti
    </a>
</div>

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[560px]">
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr class="text-xs text-gray-600 uppercase tracking-wider">
                    <th class="px-4 md:px-6 py-3.5 text-left font-semibold">Jenis</th>
                    <th class="px-4 md:px-6 py-3.5 text-left font-semibold">Periode</th>
                    <th class="px-4 md:px-6 py-3.5 text-left font-semibold">Durasi</th>
                    <th class="px-4 md:px-6 py-3.5 text-left font-semibold hidden sm:table-cell">Keterangan</th>
                    <th class="px-4 md:px-6 py-3.5 text-left font-semibold">Status</th>
                    <th class="px-4 md:px-6 py-3.5 text-left font-semibold">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($izin as $iz)
                <tr class="hover:bg-gray-50 transition-colors duration-200">
                    <td class="px-4 md:px-6 py-4">
                        @php
                            $jenisColor = match($iz->jenis) {
                                'sakit'         => 'bg-red-50 text-red-700 ring-1 ring-red-200/50',
                                'cuti'          => 'bg-purple-50 text-purple-700 ring-1 ring-purple-200/50',
                                'keperluan_lain'=> 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/50',
                                default         => 'bg-gray-100 text-gray-600',
                            };
                        @endphp
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold {{ $jenisColor }}">
                            {{ ucfirst(str_replace('_', ' ', $iz->jenis)) }}
                        </span>
                    </td>
                    <td class="px-4 md:px-6 py-4 text-xs text-gray-700">
                        <div>{{ $iz->tanggal_mulai->format('d/m/Y') }}</div>
                        @if($iz->tanggal_mulai != $iz->tanggal_selesai)
                            <div class="text-gray-500">s/d {{ $iz->tanggal_selesai->format('d/m/Y') }}</div>
                        @endif
                    </td>
                    <td class="px-4 md:px-6 py-4 text-xs font-medium text-gray-700">{{ $iz->durasiHari() }} hari</td>
                    <td class="px-4 md:px-6 py-4 text-xs text-gray-500 max-w-[180px] hidden sm:table-cell">
                        <span class="truncate block">{{ $iz->keterangan ?? '-' }}</span>
                    </td>
                    <td class="px-4 md:px-6 py-4">
                        @php $c = match($iz->status) {
                            'pending'   => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/50',
                            'disetujui' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/50',
                            'ditolak'   => 'bg-red-50 text-red-700 ring-1 ring-red-200/50',
                            default     => 'bg-gray-100 text-gray-600',
                        }; @endphp
                        <span class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ $c }}">
                            {{ ucfirst($iz->status) }}
                        </span>
                    </td>
                    <td class="px-4 md:px-6 py-4">
                        <a href="{{ route('karyawan.izin.show', $iz) }}"
                            class="inline-flex items-center gap-1 text-xs bg-white border border-pink-200 hover:bg-pink-50 text-pink-600 px-2.5 py-1.5 rounded-xl font-semibold transition-all duration-200">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Lihat
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center gap-3 text-gray-500">
                            <svg class="w-12 h-12 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Belum ada pengajuan izin</p>
                                <p class="text-xs mt-1">Klik tombol "Ajukan Izin" untuk membuat pengajuan baru</p>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($izin->hasPages())
        <div class="px-4 md:px-6 py-4 border-t border-gray-200">
            {{ $izin->links() }}
        </div>
    @endif
</div>

@endsection
