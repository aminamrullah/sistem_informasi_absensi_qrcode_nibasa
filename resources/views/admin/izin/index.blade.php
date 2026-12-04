@extends('layouts.app')
@section('title', 'Pengajuan Izin')
@section('content')

{{-- Breadcrumb --}}
<nav class="flex items-center gap-1.5 text-sm text-gray-500 mb-6">
    <a href="{{ route('admin.dashboard') }}" class="hover:text-pink-600 transition-colors duration-200">Dashboard</a>
    <svg class="w-4 h-4 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <span class="text-gray-900 font-medium">Pengajuan Izin</span>
</nav>

{{-- Filter --}}
<div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between mb-6">
    <form class="flex gap-2 items-center" method="GET">
        <select name="status"
            class="border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
            <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
        </select>
        <button type="submit"
            class="bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white px-4 py-3 rounded-xl text-sm font-semibold shadow-lg shadow-pink-500/25 transition-all duration-200 hover:-translate-y-0.5">
            Filter
        </button>
        @if(request('status'))
            <a href="{{ route('admin.izin.index') }}"
                class="bg-white border border-pink-200 hover:bg-pink-50 text-pink-600 px-3 py-3 rounded-xl text-sm font-semibold transition-all duration-200">
                Reset
            </a>
        @endif
    </form>
    <span class="text-sm text-gray-500">{{ $izin->total() }} pengajuan</span>
</div>

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[700px]">
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Karyawan</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Jenis</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Periode</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Durasi</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Keterangan</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Status</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-600 uppercase font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($izin as $iz)
                <tr class="hover:bg-gray-50 transition-colors duration-200 {{ $iz->isPending() ? 'bg-amber-50/30' : '' }}">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-pink-200 to-pink-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <span class="text-xs font-bold text-pink-600">
                                    {{ strtoupper(substr($iz->karyawan->nama_lengkap, 0, 1)) }}
                                </span>
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">{{ $iz->karyawan->nama_lengkap }}</div>
                                <div class="text-xs text-gray-500 capitalize">{{ $iz->karyawan->jabatan }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $jenisColor = match($iz->jenis) {
                                'sakit'         => 'bg-red-50 text-red-700 ring-1 ring-red-200/50',
                                'cuti'          => 'bg-purple-50 text-purple-700 ring-1 ring-purple-200/50',
                                'keperluan_lain'=> 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/50',
                                default         => 'bg-gray-100 text-gray-600 ring-1 ring-gray-200/50',
                            };
                        @endphp
                        <span class="inline-flex items-center rounded-lg px-2.5 py-1 text-xs font-semibold {{ $jenisColor }}">
                            {{ ucfirst(str_replace('_', ' ', $iz->jenis)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs text-gray-700">
                        <div>{{ $iz->tanggal_mulai->format('d/m/Y') }}</div>
                        @if($iz->tanggal_mulai != $iz->tanggal_selesai)
                            <div class="text-gray-500">s/d {{ $iz->tanggal_selesai->format('d/m/Y') }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-xs font-medium text-gray-700">
                        {{ $iz->durasiHari() }} hari
                    </td>
                    <td class="px-6 py-4 text-xs text-gray-500 max-w-[160px]">
                        <p class="truncate">{{ $iz->keterangan ?? '-' }}</p>
                    </td>
                    <td class="px-6 py-4">
                        @php $c = match($iz->status) {
                            'pending'   => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/50',
                            'disetujui' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/50',
                            'ditolak'   => 'bg-red-50 text-red-700 ring-1 ring-red-200/50',
                            default     => 'bg-gray-100 text-gray-600 ring-1 ring-gray-200/50',
                        }; @endphp
                        <span class="rounded-lg px-2.5 py-1 text-xs font-semibold {{ $c }}">
                            {{ ucfirst($iz->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($iz->isPending())
                        <div class="flex gap-1.5">
                            <form method="POST" action="{{ route('admin.izin.approve', $iz) }}">
                                @csrf
                                <button class="inline-flex items-center gap-1 text-xs bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white px-3 py-1.5 rounded-xl font-semibold shadow-lg shadow-pink-500/25 transition-all duration-200 hover:-translate-y-0.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Setuju
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.izin.reject', $iz) }}">
                                @csrf
                                <button class="inline-flex items-center gap-1 text-xs bg-red-50 hover:bg-red-100 text-red-700 px-3 py-1.5 rounded-xl font-semibold transition-all duration-200">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Tolak
                                </button>
                            </form>
                        </div>
                        @else
                            <span class="text-xs text-gray-500">
                                oleh {{ $iz->approvedBy?->name ?? '-' }}
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-16 h-16 bg-pink-50 rounded-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <p class="text-sm font-medium text-gray-500">Tidak ada pengajuan izin</p>
                            <p class="text-xs text-gray-500">Belum ada pengajuan izin yang masuk</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($izin->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $izin->links() }}
        </div>
    @endif
</div>

@endsection