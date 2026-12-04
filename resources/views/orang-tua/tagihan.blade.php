@extends('layouts.app')
@section('title', 'Tagihan SPP Bulanan')

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-800">Tagihan & Pembayaran SPP</h2>
    <p class="text-sm text-gray-500">Unggah bukti transfer dengan aman (disimpan pada direktori privat terotorisasi).</p>
</div>

<div class="space-y-4">
    @forelse($tagihanList as $t)
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="font-mono text-xs font-bold text-pink-600">{{ $t->kode_tagihan }}</span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $t->status === 'lunas' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                    {{ str_replace('_', ' ', $t->status) }}
                </span>
            </div>
            <div class="font-extrabold text-lg text-gray-900 mt-1">Rp {{ number_format($t->total_tagihan, 0, ',', '.') }}</div>
            <div class="text-xs text-gray-500">{{ $t->anak?->nama_lengkap }} • Periode {{ $t->bulan }}/{{ $t->tahun }} • Jatuh Tempo {{ $t->tanggal_jatuh_tempo->format('d M Y') }}</div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('orang-tua.tagihan.pdf', $t) }}" class="px-3.5 py-2 rounded-xl border border-gray-200 text-xs font-bold text-gray-700 hover:bg-gray-50">
                Unduh Invoice PDF
            </a>
            @if($t->status !== 'lunas')
                <form method="POST" action="{{ route('orang-tua.tagihan.bayar', $t) }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2">
                    @csrf
                    <select name="metode_pembayaran" required class="rounded-xl border border-gray-200 px-3 py-2 text-xs">
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="QRIS">QRIS</option>
                        <option value="Tunai TU">Tunai Meja TU</option>
                    </select>
                    <input type="file" name="bukti_bayar" required accept=".jpg,.jpeg,.png,.pdf" class="text-xs text-gray-500 max-w-[180px]">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-pink-600 hover:bg-pink-700 text-white text-xs font-bold">
                        Unggah Bukti
                    </button>
                </form>
            @endif
        </div>
    </div>
    @empty
    <div class="bg-white rounded-2xl border border-gray-200 p-10 text-center text-sm text-gray-400">Belum ada tagihan.</div>
    @endforelse
</div>
<div class="mt-4">{{ $tagihanList->links() }}</div>
@endsection

