@extends('layouts.app')
@section('title', 'Growth Tracker (Tumbuh Kembang Anak)')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Growth Tracker Anak</h2>
        <p class="text-sm text-gray-500">Pencatatan berat badan, tinggi badan, lingkar kepala, dan klasifikasi status gizi.</p>
    </div>
    <form method="GET">
        <select name="anak_id" onchange="this.form.submit()" class="select2-search min-w-[220px] rounded-xl border border-gray-200 px-3.5 py-2 text-sm bg-white" data-placeholder="Cari nama siswa...">
            @foreach($anakList as $a)
                <option value="{{ $a->id }}" @selected((int)$anakId === $a->id)>{{ $a->nama_lengkap }} ({{ $a->kode_anak }})</option>
            @endforeach
        </select>
    </form>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <h3 class="font-bold text-gray-800 mb-4">Catat Pengukuran Baru</h3>
        <form method="POST" action="{{ route('daycare.tumbuh-kembang.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Anak *</label>
                <select name="anak_id" required class="select2-search w-full rounded-xl border border-gray-200 px-3 py-2 text-sm" data-placeholder="Cari nama siswa...">
                    @foreach($anakList as $a)
                        <option value="{{ $a->id }}" @selected((int)$anakId === $a->id)>{{ $a->nama_lengkap }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Ukur *</label>
                <input type="date" name="tanggal_ukur" value="{{ today()->toDateString() }}" required class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-3 gap-2">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Berat (kg) *</label>
                    <input type="number" step="0.1" name="berat_badan_kg" required class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Tinggi (cm) *</label>
                    <input type="number" step="0.1" name="tinggi_badan_cm" required class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">L. Kepala</label>
                    <input type="number" step="0.1" name="lingkar_kepala_cm" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Perkembangan</label>
                <textarea name="catatan_perkembangan" rows="3" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm"></textarea>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-pink-600 hover:bg-pink-700 text-white font-bold text-sm transition">
                Simpan Pengukuran
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <h3 class="font-bold text-gray-800 mb-4">Riwayat Pengukuran {{ $anakTerpilih?->nama_lengkap }}</h3>
        <div class="table-responsive">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 font-bold border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Usia</th>
                        <th class="px-4 py-3">BB (kg)</th>
                        <th class="px-4 py-3">TB (cm)</th>
                        <th class="px-4 py-3">Status Gizi</th>
                        <th class="px-4 py-3">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($riwayat as $row)
                    <tr>
                        <td class="px-4 py-3 text-xs">{{ $row->tanggal_ukur->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-xs">{{ $row->usia_bulan }} bln</td>
                        <td class="px-4 py-3 font-bold">{{ $row->berat_badan_kg }}</td>
                        <td class="px-4 py-3 font-bold">{{ $row->tinggi_badan_cm }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $row->status_gizi === 'gizi_baik' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }} capitalize">
                                {{ str_replace('_', ' ', $row->status_gizi) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-600">{{ $row->catatan_perkembangan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Belum ada data pertumbuhan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $riwayat->links() }}</div>
    </div>
</div>
@endsection

