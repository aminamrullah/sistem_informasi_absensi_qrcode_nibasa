@extends('layouts.app')
@section('title', 'Buku Penghubung Digital')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Buku Penghubung Harian Anak</h2>
        <p class="text-sm text-gray-500">Laporan kegiatan makan, tidur siang, bermain, dan kondisi anak dari pengasuh.</p>
    </div>
    <form method="GET" class="flex gap-2">
        <select name="anak_id" onchange="this.form.submit()" class="rounded-xl border border-gray-200 px-3 py-2 text-sm bg-white">
            <option value="">Semua Anak</option>
            @foreach($anakList as $a)
                <option value="{{ $a->id }}" @selected((int)request('anak_id') === $a->id)>{{ $a->nama_lengkap }}</option>
            @endforeach
        </select>
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" onchange="this.form.submit()" class="rounded-xl border border-gray-200 px-3 py-2 text-sm bg-white">
    </form>
</div>

<div class="space-y-4">
    @forelse($aktivitasList as $akt)
        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-pink-50 text-pink-700 uppercase">{{ $akt->kategori }}</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 capitalize">Mood: {{ $akt->mood }}</span>
                </div>
                <span class="text-xs font-mono text-gray-400">{{ $akt->tanggal->format('d M Y') }} • {{ $akt->waktu }}</span>
            </div>
            <h3 class="font-bold text-gray-900">{{ $akt->anak?->nama_lengkap }} — {{ $akt->judul }}</h3>
            <p class="text-sm text-gray-600 mt-1">{{ $akt->deskripsi }}</p>
            <div class="mt-2 text-xs text-gray-400">Pengasuh: {{ $akt->pengasuh?->nama_lengkap ?? '-' }}</div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-gray-200 p-10 text-center text-sm text-gray-400">
            Belum ada catatan buku penghubung.
        </div>
    @endforelse
</div>
<div class="mt-5">{{ $aktivitasList->links() }}</div>
@endsection

