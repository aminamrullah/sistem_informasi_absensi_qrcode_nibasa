@extends('layouts.app')
@section('title', 'Pendaftaran Anak Online')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Verifikasi Pendaftaran Online</h2>
        <p class="text-sm text-gray-500">Daftar calon anak didik dari formulir web publik beserta status persetujuan UU PDP.</p>
    </div>
    <form method="GET" class="flex items-center gap-2">
        <select name="status" onchange="this.form.submit()" class="rounded-xl border border-gray-200 px-8 py-2 text-sm bg-white">
            <option value="">Semua Status</option>
            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
            <option value="diterima" @selected(request('status') === 'diterima')>Diterima</option>
            <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
        </select>
    </form>
</div>

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500 font-bold border-b border-gray-100">
                <tr>
                    <th class="px-5 py-3.5">Kode & Tanggal</th>
                    <th class="px-5 py-3.5">Calon Anak</th>
                    <th class="px-5 py-3.5">Orang Tua / Wali</th>
                    <th class="px-5 py-3.5">Paket & Consent</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pendaftaran as $item)
                <tr class="hover:bg-gray-50/60">
                    <td class="px-5 py-4">
                        <div class="font-mono font-bold text-xs text-pink-600">{{ $item->kode_pendaftaran }}</div>
                        <div class="text-xs text-gray-400">{{ $item->created_at->format('d/m/Y H:i') }}</div>
                    </td>
                    <td class="px-5 py-4">
                        <div class="font-bold text-gray-800">{{ $item->nama_anak }} ({{ $item->jenis_kelamin }})</div>
                        <div class="text-xs text-gray-500">Lahir: {{ $item->tanggal_lahir_anak->format('d M Y') }}</div>
                        @if($item->alergi_catatan_medis)
                            <div class="text-[11px] text-amber-700 mt-0.5">Medis: {{ $item->alergi_catatan_medis }}</div>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        <div class="font-semibold text-gray-800">{{ $item->nama_orang_tua }} ({{ ucfirst($item->hubungan) }})</div>
                        <div class="text-xs text-gray-500">{{ $item->email_orang_tua }} • {{ $item->no_hp_orang_tua }}</div>
                        <div class="text-xs text-gray-400">{{ $item->domisili_kecamatan }}</div>
                    </td>
                    <td class="px-5 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-pink-50 text-pink-700 capitalize">{{ $item->paket_layanan }}</span>
                        <div class="text-[11px] mt-1 text-emerald-700">UU PDP: {{ $item->consent_privasi_uupdp ? 'Setuju' : 'Tidak' }}</div>
                        <div class="text-[11px] text-gray-500">Foto Web: {{ $item->consent_foto_publikasi ? 'Diizinkan' : 'Tidak Diizinkan' }}</div>
                    </td>
                    <td class="px-5 py-4">
                        @php
                            $badge = match($item->status) {
                                'diterima' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'ditolak' => 'bg-red-50 text-red-700 border-red-200',
                                default => 'bg-amber-50 text-amber-700 border-amber-200',
                            };
                        @endphp
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold border {{ $badge }} uppercase">{{ $item->status }}</span>
                    </td>
                    <td class="px-5 py-4 text-right space-x-1 whitespace-nowrap">
                        @if($item->status === 'pending')
                            <form method="POST" action="{{ route('admin.pendaftaran.approve', $item) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                                    Terima & Buat Akun
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.pendaftaran.reject', $item) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold transition">
                                    Tolak
                                </button>
                            </form>
                        @elseif($item->anak)
                            <a href="{{ route('admin.anak.show', $item->anak) }}" class="text-xs font-bold text-pink-600 hover:underline">Lihat Profil Anak &rarr;</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-10 text-center text-gray-400">Belum ada data pendaftaran online.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-gray-100">{{ $pendaftaran->links() }}</div>
</div>
@endsection

