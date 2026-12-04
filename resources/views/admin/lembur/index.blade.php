@extends('layouts.app')
@section('title', 'Persetujuan & Data Lembur')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Kelola Pengajuan Lembur</h2>
            <p class="text-sm text-gray-500 mt-0.5">Daftar lembur karyawan dan persetujuan kompensasi waktu kerja</p>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 mb-6">
        <form method="GET" action="{{ route('admin.lembur.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Status Persetujuan</label>
                <select name="status" class="w-full rounded-xl border-gray-300 text-xs focus:ring-pink-500 focus:border-pink-500">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu (Pending)</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui (Approved)</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak (Rejected)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Bulan</label>
                <select name="bulan" class="w-full rounded-xl border-gray-300 text-xs focus:ring-pink-500 focus:border-pink-500">
                    <option value="">Semua Bulan</option>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ request('bulan', now()->month) == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create(null, $m)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Tahun</label>
                <input type="number" name="tahun" value="{{ request('tahun', now()->year) }}"
                    class="w-full rounded-xl border-gray-300 text-xs focus:ring-pink-500 focus:border-pink-500">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit"
                    class="w-full bg-pink-600 hover:bg-pink-700 text-white font-semibold text-xs py-2 px-4 rounded-xl transition">
                    Filter Data
                </button>
                <a href="{{ route('admin.lembur.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-600 font-semibold text-xs py-2 px-3 rounded-xl transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel Lembur --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50/75 border-b border-gray-200 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                    <tr>
                        <th class="px-5 py-3.5">Karyawan</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Jam Lembur</th>
                        <th class="px-5 py-3.5">Durasi</th>
                        <th class="px-5 py-3.5">Alasan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($lemburList as $lembur)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="font-bold text-gray-900">{{ $lembur->karyawan->nama_lengkap }}</div>
                                <div class="text-xs text-gray-500 font-mono">{{ $lembur->karyawan->nik }} • {{ ucfirst($lembur->karyawan->jabatan) }}</div>
                            </td>
                            <td class="px-5 py-4 text-gray-800 font-medium whitespace-nowrap">
                                {{ $lembur->tanggal->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-5 py-4 text-gray-600 font-mono text-xs whitespace-nowrap">
                                {{ substr($lembur->jam_mulai, 0, 5) }} - {{ substr($lembur->jam_selesai, 0, 5) }} WIB
                            </td>
                            <td class="px-5 py-4 text-gray-700 font-semibold whitespace-nowrap">
                                {{ intdiv($lembur->durasi_menit, 60) }}j {{ $lembur->durasi_menit % 60 }}m
                            </td>
                            <td class="px-5 py-4 text-gray-600 max-w-xs truncate" title="{{ $lembur->alasan_lembur }}">
                                {{ $lembur->alasan_lembur }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($lembur->status_persetujuan === 'approved')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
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
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                @if($lembur->status_persetujuan === 'pending')
                                    <div class="flex items-center justify-end gap-1.5">
                                        <form action="{{ route('admin.lembur.approve', $lembur) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg shadow-sm transition">
                                                Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.lembur.reject', $lembur) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold px-3 py-1.5 rounded-lg border border-red-200 transition">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-gray-400 font-medium">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-gray-400">
                                Tidak ada pengajuan lembur yang sesuai dengan kriteria filter.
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

