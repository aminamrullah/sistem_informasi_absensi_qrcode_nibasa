@extends('layouts.app')
@section('title', 'Riwayat Presensi Anak')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Riwayat Kedatangan &amp; Penjemputan Anak</h2>
        <p class="text-sm text-gray-500">Scan QR di pintu masuk Nibasa saat mengantar maupun menjemput ananda.</p>
    </div>
    <a href="{{ route('orang-tua.presensi.scan') }}"
        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-pink-600 hover:bg-pink-700 text-white text-sm font-bold shadow-sm transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        Scan QR Pintu Masuk
    </a>
</div>

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500 font-bold border-b border-gray-100">
                <tr><th class="px-5 py-3">Tanggal</th><th class="px-5 py-3">Anak</th><th class="px-5 py-3">Jam Datang</th><th class="px-5 py-3">Jam Jemput</th><th class="px-5 py-3">Suhu</th><th class="px-5 py-3">Status</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($presensiList as $p)
                <tr>
                    <td class="px-5 py-3 text-xs">{{ $p->tanggal->format('d M Y') }}</td>
                    <td class="px-5 py-3 font-bold text-gray-800">{{ $p->anak?->nama_lengkap }}</td>
                    <td class="px-5 py-3 text-xs">{{ $p->jam_datang ?? '-' }} ({{ $p->pengantar ?? '-' }})</td>
                    <td class="px-5 py-3 text-xs">{{ $p->jam_jemput ?? '-' }} ({{ $p->penjemput ?? '-' }})</td>
                    <td class="px-5 py-3 text-xs font-mono">{{ $p->suhu_tubuh ? $p->suhu_tubuh.'°C' : '-' }}</td>
                    <td class="px-5 py-3"><span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-pink-50 text-pink-700 uppercase">{{ $p->status }}</span></td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">Belum ada riwayat presensi anak.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-gray-100">{{ $presensiList->links() }}</div>
</div>
@endsection

