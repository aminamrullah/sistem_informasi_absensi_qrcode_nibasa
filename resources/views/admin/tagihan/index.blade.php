@extends('layouts.app')
@section('title', 'Tagihan Bulanan & Billing SPP')

@section('content')
<div class="mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Tagihan SPP & Billing Daycare</h2>
        <p class="text-sm text-gray-500">Terbitkan tagihan bulanan, verifikasi bukti transfer, dan kirim pengingat tagihan via Email.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.tagihan.pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
            class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
            Ekspor Laporan PDF
        </a>
        <form method="POST" action="{{ route('admin.tagihan.generate') }}" class="flex items-center gap-2">
            @csrf
            <input type="hidden" name="bulan" value="{{ $bulan }}">
            <input type="hidden" name="tahun" value="{{ $tahun }}">
            <button type="submit" class="px-4 py-2 rounded-xl bg-pink-600 hover:bg-pink-700 text-white text-xs font-bold transition">
                + Generate Tagihan Bulan Ini
            </button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-gray-200 p-4">
        <div class="text-xs text-gray-500">Periode Tagihan</div>
        <form method="GET" class="mt-1 flex gap-2">
            <select name="bulan" onchange="this.form.submit()" class="rounded-lg border border-gray-200 px-2 py-1 text-sm font-bold">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" @selected($bulan === $m)>Bulan {{ $m }}</option>
                @endfor
            </select>
            <input type="number" name="tahun" value="{{ $tahun }}" class="w-20 rounded-lg border border-gray-200 px-2 py-1 text-sm font-bold">
        </form>
    </div>
    <div class="bg-white rounded-2xl border border-emerald-200 p-4">
        <div class="text-xs text-emerald-600 font-semibold">Total Lunas</div>
        <div class="text-xl font-extrabold text-gray-900 mt-1">Rp {{ number_format($totalLunas, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-amber-200 p-4">
        <div class="text-xs text-amber-600 font-semibold">Belum Lunas / Verifikasi</div>
        <div class="text-xl font-extrabold text-gray-900 mt-1">Rp {{ number_format($totalPending, 0, ',', '.') }}</div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500 font-bold border-b border-gray-100">
                <tr>
                    <th class="px-5 py-3.5">Invoice</th>
                    <th class="px-5 py-3.5">Anak & Orang Tua</th>
                    <th class="px-5 py-3.5">Total & Jatuh Tempo</th>
                    <th class="px-5 py-3.5">Bukti Bayar</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($tagihanList as $t)
                <tr>
                    <td class="px-5 py-3.5">
                        <div class="font-mono font-bold text-xs text-pink-600">{{ $t->kode_tagihan }}</div>
                        <div class="text-xs text-gray-500 capitalize">Paket {{ $t->paket_layanan }}</div>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="font-bold text-gray-800">{{ $t->anak?->nama_lengkap }}</div>
                        <div class="text-xs text-gray-500">{{ $t->orangTua?->nama_lengkap }} ({{ $t->orangTua?->no_hp }})</div>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="font-bold text-gray-900">Rp {{ number_format($t->total_tagihan, 0, ',', '.') }}</div>
                        <div class="text-xs text-gray-400">Tempo: {{ $t->tanggal_jatuh_tempo->format('d/m/Y') }}</div>
                    </td>
                    <td class="px-5 py-3.5 text-xs">
                        @if($t->bukti_bayar)
                            <a href="{{ route('files.tagihan.bukti', $t) }}" target="_blank" class="text-pink-600 font-bold underline">Lihat Bukti Privat</a>
                            <div class="text-gray-400">{{ $t->metode_pembayaran }}</div>
                        @else
                            <span class="text-gray-400">Belum diunggah</span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5">
                        @php
                            $bc = match($t->status) {
                                'lunas' => 'bg-emerald-50 text-emerald-700',
                                'menunggu_verifikasi' => 'bg-blue-50 text-blue-700',
                                default => 'bg-amber-50 text-amber-700',
                            };
                        @endphp
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $bc }} uppercase">{{ str_replace('_', ' ', $t->status) }}</span>
                    </td>
                    <td class="px-5 py-3.5 text-right space-x-1 whitespace-nowrap">
                        @if($t->status !== 'lunas')
                            <form method="POST" action="{{ route('admin.tagihan.verifikasi', $t) }}" class="inline">
                                @csrf
                                <input type="hidden" name="status" value="lunas">
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-bold">Tandai Lunas</button>
                            </form>
                            <form method="POST" action="{{ route('admin.tagihan.pengingat', $t) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-pink-50 text-pink-700 text-xs font-bold">Kirim Pengingat</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-10 text-center text-gray-400">Belum ada tagihan pada periode ini. Klik "Generate Tagihan Bulan Ini".</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-gray-100">{{ $tagihanList->links() }}</div>
</div>
@endsection

