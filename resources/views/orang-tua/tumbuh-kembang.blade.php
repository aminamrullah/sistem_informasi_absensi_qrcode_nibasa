@extends('layouts.app')
@section('title', 'Growth Tracker Anak')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Growth Tracker (Tumbuh Kembang)</h2>
        <p class="text-sm text-gray-500">Grafik perkembangan berat badan, tinggi badan, dan evaluasi status gizi anak.</p>
    </div>
    <div class="flex gap-2">
        <form method="GET">
            <select name="anak_id" onchange="this.form.submit()" class="rounded-xl border border-gray-200 px-3 py-2 text-sm bg-white">
                @foreach($anakList as $a)
                    <option value="{{ $a->id }}" @selected($anakTerpilih?->id === $a->id)>{{ $a->nama_lengkap }}</option>
                @endforeach
            </select>
        </form>
        @if($anakTerpilih)
            <a href="{{ route('orang-tua.anak.pdf', $anakTerpilih) }}" class="px-4 py-2 rounded-xl bg-pink-600 text-white text-xs font-bold flex items-center">Unduh PDF</a>
        @endif
    </div>
</div>

<div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm mb-6">
    <canvas id="growthChart" height="90"></canvas>
</div>

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500 font-bold border-b border-gray-100">
                <tr><th class="px-5 py-3">Tanggal Ukur</th><th class="px-5 py-3">Usia</th><th class="px-5 py-3">Berat (kg)</th><th class="px-5 py-3">Tinggi (cm)</th><th class="px-5 py-3">Status Gizi</th><th class="px-5 py-3">Catatan</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($riwayat as $row)
                <tr>
                    <td class="px-5 py-3 text-xs">{{ $row->tanggal_ukur->format('d M Y') }}</td>
                    <td class="px-5 py-3 text-xs">{{ $row->usia_bulan }} bln</td>
                    <td class="px-5 py-3 font-bold">{{ $row->berat_badan_kg }}</td>
                    <td class="px-5 py-3 font-bold">{{ $row->tinggi_badan_cm }}</td>
                    <td class="px-5 py-3">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $row->status_gizi === 'gizi_baik' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }} capitalize">
                            {{ str_replace('_', ' ', $row->status_gizi) }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-xs text-gray-600">{{ $row->catatan_perkembangan ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">Belum ada data pertumbuhan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('growthChart');
if (ctx) {
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($riwayat->map(fn($r) => $r->tanggal_ukur->format('d M Y'))),
            datasets: [
                {
                    label: 'Berat Badan (kg)',
                    data: @json($riwayat->pluck('berat_badan_kg')),
                    borderColor: '#db2777',
                    backgroundColor: 'rgba(219, 39, 119, 0.1)',
                    tension: 0.3
                },
                {
                    label: 'Tinggi Badan (cm)',
                    data: @json($riwayat->pluck('tinggi_badan_cm')),
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    tension: 0.3
                }
            ]
        }
    });
}
</script>
@endpush

