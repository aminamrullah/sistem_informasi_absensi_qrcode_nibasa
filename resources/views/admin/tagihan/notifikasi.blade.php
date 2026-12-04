@extends('layouts.app')
@section('title', 'Log Notifikasi WhatsApp & Email')

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-800">Riwayat Notifikasi WhatsApp & Email</h2>
    <p class="text-sm text-gray-500">Log pengiriman otomatis pengingat jemput anak, tagihan bulanan, dan verifikasi pendaftaran.</p>
</div>

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500 font-bold border-b border-gray-100">
                <tr>
                    <th class="px-5 py-3.5">Waktu</th>
                    <th class="px-5 py-3.5">Channel & Jenis</th>
                    <th class="px-5 py-3.5">Tujuan</th>
                    <th class="px-5 py-3.5">Pesan</th>
                    <th class="px-5 py-3.5">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($logs as $log)
                <tr>
                    <td class="px-5 py-3.5 text-xs text-gray-500">{{ $log->sent_at?->format('d/m/Y H:i') }}</td>
                    <td class="px-5 py-3.5 text-xs">
                        <span class="px-2 py-0.5 rounded-full font-bold uppercase {{ $log->channel === 'whatsapp' ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700' }}">{{ $log->channel }}</span>
                        <div class="mt-1 text-gray-500">{{ str_replace('_', ' ', $log->jenis) }}</div>
                    </td>
                    <td class="px-5 py-3.5 text-xs font-mono">{{ $log->tujuan }}</td>
                    <td class="px-5 py-3.5 text-xs text-gray-700 max-w-md">{{ $log->pesan }}</td>
                    <td class="px-5 py-3.5">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase bg-gray-100 text-gray-700">{{ $log->status }}</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400">Belum ada log notifikasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-gray-100">{{ $logs->links() }}</div>
</div>
@endsection

