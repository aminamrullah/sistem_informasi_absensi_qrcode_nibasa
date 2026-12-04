@extends('layouts.app')
@section('title', 'Riwayat Pengajuan Lembur')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Pengajuan Lembur Saya</h2>
            <p class="text-sm text-gray-500 mt-0.5">Daftar jam kerja lembur yang diajukan ke pimpinan / admin TU</p>
        </div>
        <a href="{{ route('karyawan.lembur.create') }}"
            class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white font-semibold text-sm px-4 py-2.5 rounded-xl shadow-md shadow-pink-500/20 transition active:scale-95">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Ajukan Lembur Baru
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50/75 border-b border-gray-200 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                    <tr>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Waktu Lembur</th>
                        <th class="px-5 py-3.5">Durasi</th>
                        <th class="px-5 py-3.5">Alasan</th>
                        <th class="px-5 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($lemburList as $lembur)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-5 py-4 font-semibold text-gray-900 whitespace-nowrap">
                                {{ $lembur->tanggal->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-5 py-4 text-gray-600 font-mono text-xs whitespace-nowrap">
                                {{ substr($lembur->jam_mulai, 0, 5) }} - {{ substr($lembur->jam_selesai, 0, 5) }} WIB
                            </td>
                            <td class="px-5 py-4 text-gray-700 font-medium whitespace-nowrap">
                                {{ intdiv($lembur->durasi_menit, 60) }}j {{ $lembur->durasi_menit % 60 }}m
                            </td>
                            <td class="px-5 py-4 text-gray-600 max-w-xs truncate" title="{{ $lembur->alasan_lembur }}">
                                {{ $lembur->alasan_lembur }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($lembur->status_persetujuan === 'approved')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        Disetujui
                                    </span>
                                @elseif($lembur->status_persetujuan === 'rejected')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        Menunggu
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-gray-400">
                                Belum ada riwayat pengajuan lembur.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($lemburList->hasPages())
            <div class="px-5 py-4 border-t border-gray-100">
                {{ $lemburList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

