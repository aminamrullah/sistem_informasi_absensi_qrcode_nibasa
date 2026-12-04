@extends('layouts.app')
@section('title', 'Data Anak Didik Daycare')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Data Anak Didik</h2>
        <p class="text-sm text-gray-500">Kelola profil anak, pengasuh penanggung jawab, dan preferensi privasi UU PDP.</p>
    </div>
    <a href="{{ route('admin.anak.create') }}"
        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-pink-500 to-pink-600 text-white text-sm font-bold shadow-md shadow-pink-500/25">
        + Tambah Anak Baru
    </a>
</div>

<form method="GET" class="bg-white rounded-2xl border border-gray-200 p-4 mb-6 grid grid-cols-1 sm:grid-cols-4 gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / kode anak..."
        class="rounded-xl border border-gray-200 px-3.5 py-2 text-sm outline-none focus:border-pink-400">
    <select name="kelompok_usia" class="rounded-xl border border-gray-200 px-3.5 py-2 text-sm">
        <option value="">Semua Kelompok Usia</option>
        <option value="bayi" @selected(request('kelompok_usia') === 'bayi')>Bayi (&lt;1 thn)</option>
        <option value="toddler" @selected(request('kelompok_usia') === 'toddler')>Toddler (1-3 thn)</option>
        <option value="playgroup" @selected(request('kelompok_usia') === 'playgroup')>Playgroup (3-4 thn)</option>
        <option value="tk" @selected(request('kelompok_usia') === 'tk')>TK (&ge;4 thn)</option>
    </select>
    <select name="paket_layanan" class="rounded-xl border border-gray-200 px-3.5 py-2 text-sm">
        <option value="">Semua Paket</option>
        <option value="fullday" @selected(request('paket_layanan') === 'fullday')>Fullday</option>
        <option value="reguler" @selected(request('paket_layanan') === 'reguler')>Reguler</option>
        <option value="halfday" @selected(request('paket_layanan') === 'halfday')>Halfday</option>
    </select>
    <button type="submit" class="rounded-xl bg-pink-600 hover:bg-pink-700 text-white font-bold text-sm py-2 transition">Filter Data</button>
</form>

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500 font-bold border-b border-gray-100">
                <tr>
                    <th class="px-5 py-3.5">Anak</th>
                    <th class="px-5 py-3.5">Usia & Kelompok</th>
                    <th class="px-5 py-3.5">Orang Tua</th>
                    <th class="px-5 py-3.5">Pengasuh</th>
                    <th class="px-5 py-3.5">Paket & Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($anakList as $anak)
                <tr class="hover:bg-gray-50/60">
                    <td class="px-5 py-3.5">
                        <div class="font-bold text-gray-800">{{ $anak->nama_lengkap }}</div>
                        <div class="text-xs font-mono text-pink-600">{{ $anak->kode_anak }} • {{ $anak->jenis_kelamin }}</div>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="font-semibold text-gray-700">{{ $anak->labelUsia() }}</div>
                        <div class="text-xs text-gray-500 capitalize">{{ $anak->kelompok_usia }} • {{ $anak->domisili_kecamatan }}</div>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="font-medium text-gray-800">{{ $anak->orangTua?->nama_lengkap }}</div>
                        <div class="text-xs text-gray-500">{{ $anak->orangTua?->no_hp }}</div>
                    </td>
                    <td class="px-5 py-3.5 text-xs text-gray-600">
                        {{ $anak->pengasuh?->nama_lengkap ?? 'Belum ditentukan' }}
                    </td>
                    <td class="px-5 py-3.5">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-pink-50 text-pink-700 capitalize">{{ $anak->paket_layanan }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $anak->status === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-600' }} capitalize">{{ $anak->status }}</span>
                    </td>
                    <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                        <!-- <a href="{{ route('admin.anak.kartu-qr', $anak) }}" class="text-xs font-bold text-purple-600 hover:underline">Kartu QR</a> -->
                        <a href="{{ route('admin.anak.show', $anak) }}"   class="inline-flex items-center gap-1 text-xs text-blue-700 hover:bg-blue-50 px-2 py-1.5 rounded-lg font-medium transition-colors duration-200">
                              
                             <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                        </a>
                        <a href="{{ route('admin.anak.edit', $anak) }}"   class="inline-flex items-center gap-1 text-xs text-pink-600 hover:bg-pink-50 px-2 py-1.5 rounded-lg font-medium transition-colors duration-200">
                               <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg></a>
                        <a href="{{ route('admin.anak.pdf', $anak) }}" class="text-xs font-bold text-emerald-600 hover:underline">PDF</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-10 text-center text-gray-400">Belum ada data anak.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-gray-100">{{ $anakList->links() }}</div>
</div>
@endsection

