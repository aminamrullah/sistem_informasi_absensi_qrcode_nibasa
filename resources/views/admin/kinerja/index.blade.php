@extends('layouts.app')
@section('title', 'Laporan Kinerja & Leaderboard Kedisiplinan')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Top Action Bar --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Evaluasi Kedisiplinan Karyawan</h2>
            <p class="text-sm text-gray-500 mt-0.5">Analisis keterlambatan, presensi tepat waktu, jam lembur, dan peringkat performa guru & staf.</p>
        </div>
        <div class="flex items-center gap-2">
            <form action="{{ route('admin.kinerja.kalkulasi') }}" method="POST">
                @csrf
                <input type="hidden" name="bulan" value="{{ $bulan }}">
                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <button type="submit"
                    class="inline-flex items-center gap-1.5 bg-white border border-gray-200 text-gray-700 hover:text-pink-600 hover:border-pink-200 text-xs font-bold px-3.5 py-2.5 rounded-xl shadow-sm transition active:scale-95">
                    <svg class="w-4 h-4 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Hitung Ulang Skor
                </button>
            </form>
            <a href="{{ route('admin.kinerja.pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}" target="_blank"
                class="inline-flex items-center gap-1.5 bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-pink-500/20 transition active:scale-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Ekspor Laporan PDF
            </a>
        </div>
    </div>

    {{-- Filter Periode Bulan & Tahun --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4">
        <form method="GET" action="{{ route('admin.kinerja.index') }}" class="flex flex-wrap items-center gap-3">
            <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Periode Evaluasi:</span>
            <select name="bulan" class="rounded-xl border-gray-300 text-xs font-medium focus:ring-pink-500 focus:border-pink-500">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create(null, $m)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
            <input type="number" name="tahun" value="{{ $tahun }}"
                class="w-24 rounded-xl border-gray-300 text-xs font-medium focus:ring-pink-500 focus:border-pink-500">
            <button type="submit"
                class="bg-pink-600 hover:bg-pink-700 text-white font-bold text-xs py-2 px-4 rounded-xl transition">
                Tampilkan
            </button>
        </form>
    </div>

    {{-- LEADERBOARD: Karyawan Terbaik & Karyawan Perlu Pembinaan --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Widget 1: Karyawan Terbaik (Top Performers) --}}
        <div class="bg-gradient-to-br from-emerald-50/70 via-white to-white rounded-3xl border border-emerald-200/80 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-bold text-sm shadow-sm shadow-emerald-500/30">
                        🏆
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Karyawan Paling Disiplin (Top Performers)</h3>
                        <p class="text-[11px] text-gray-500">Kehadiran konsisten, ketepatan waktu tinggi & nihil pelanggaran</p>
                    </div>
                </div>
            </div>

            <div class="space-y-3">
                @forelse($karyawanTerbaik as $index => $item)
                    @php
                        $medal = match($index) {
                            0 => '🥇',
                            1 => '🥈',
                            2 => '🥉',
                            default => '#' . ($index + 1),
                        };
                    @endphp
                    <div class="bg-white rounded-2xl p-3.5 border border-emerald-100 flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-3">
                            <span class="text-base font-bold">{{ $medal }}</span>
                            <div>
                                <div class="text-xs font-bold text-gray-900">{{ $item->karyawan->nama_lengkap }}</div>
                                <div class="text-[10px] text-gray-500 font-medium">
                                    {{ ucfirst($item->karyawan->jabatan) }} • Hadir: {{ $item->total_hadir }} hari • Telat: {{ $item->total_terlambat_frekuensi }}x
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-black font-mono text-emerald-600">{{ number_format($item->skor_kedisiplinan, 1) }}</div>
                            <span class="inline-block text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200/60">
                                {{ $item->predikat }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6 text-xs text-gray-400">Belum ada data penilaian pada periode ini.</div>
                @endforelse
            </div>
        </div>

        {{-- Widget 2: Karyawan Terendah / Perlu Pembinaan --}}
        <div class="bg-gradient-to-br from-rose-50/70 via-white to-white rounded-3xl border border-rose-200/80 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-rose-500 text-white flex items-center justify-center font-bold text-sm shadow-sm shadow-rose-500/30">
                        ⚠️
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Perlu Pembinaan & Evaluasi (Low Performers)</h3>
                        <p class="text-[11px] text-gray-500">Karyawan dengan akumulasi keterlambatan atau alpa tinggi</p>
                    </div>
                </div>
            </div>

            <div class="space-y-3">
                @forelse($karyawanTerburuk as $item)
                    @if($item->skor_kedisiplinan < 85)
                    <div class="bg-white rounded-2xl p-3.5 border border-rose-100 flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-mono font-bold text-gray-400">#{{ $item->peringkat }}</span>
                            <div>
                                <div class="text-xs font-bold text-gray-900">{{ $item->karyawan->nama_lengkap }}</div>
                                <div class="text-[10px] text-gray-500 font-medium">
                                    Telat: <span class="text-rose-600 font-bold">{{ $item->total_terlambat_frekuensi }}x ({{ $item->total_terlambat_menit }}m)</span> • Alpa: {{ $item->total_alpa }}h
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-black font-mono text-rose-600">{{ number_format($item->skor_kedisiplinan, 1) }}</div>
                            <span class="inline-block text-[10px] font-bold text-rose-700 bg-rose-50 px-2 py-0.5 rounded-full border border-rose-200/60">
                                {{ $item->predikat }}
                            </span>
                        </div>
                    </div>
                    @endif
                @empty
                    <div class="text-center py-6 text-xs text-gray-400">Seluruh karyawan memiliki rekam kedisiplinan baik.</div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- Tabel Rekap Lengkap Seluruh Karyawan --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-gray-900">Rekap Tabular Kinerja Kedisiplinan (Semua Karyawan)</h3>
            <span class="text-xs text-gray-500">{{ $semua->count() }} Karyawan Terdaftar</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50/75 border-b border-gray-200 uppercase tracking-wider text-gray-500 font-bold">
                    <tr>
                        <th class="px-4 py-3 text-center">Rank</th>
                        <th class="px-4 py-3">Nama Karyawan</th>
                        <th class="px-4 py-3 text-center">Hari Kerja</th>
                        <th class="px-4 py-3 text-center">Hadir</th>
                        <th class="px-4 py-3 text-center">Telat (x)</th>
                        <th class="px-4 py-3 text-center">Total Telat</th>
                        <th class="px-4 py-3 text-center">Lembur</th>
                        <th class="px-4 py-3 text-center">Izin/Cuti</th>
                        <th class="px-4 py-3 text-center">Alpa</th>
                        <th class="px-4 py-3 text-center">Kehadiran</th>
                        <th class="px-4 py-3 text-center">Skor Kedisiplinan</th>
                        <th class="px-4 py-3 text-center">Predikat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-medium">
                    @forelse($semua as $row)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-4 py-3.5 text-center font-bold font-mono text-gray-600">
                                #{{ $row->peringkat }}
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-bold text-gray-900">{{ $row->karyawan->nama_lengkap }}</div>
                                <div class="text-[10px] text-gray-400 font-mono">{{ $row->karyawan->nik }} • {{ ucfirst($row->karyawan->jabatan) }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-center font-mono text-gray-600">{{ $row->total_hari_kerja }}</td>
                            <td class="px-4 py-3.5 text-center font-mono font-bold text-emerald-600">{{ $row->total_hadir }}</td>
                            <td class="px-4 py-3.5 text-center font-mono {{ $row->total_terlambat_frekuensi > 0 ? 'text-amber-600 font-bold' : 'text-gray-500' }}">
                                {{ $row->total_terlambat_frekuensi }}
                            </td>
                            <td class="px-4 py-3.5 text-center font-mono text-gray-600">{{ $row->total_terlambat_menit }} m</td>
                            <td class="px-4 py-3.5 text-center font-mono text-blue-600">{{ intdiv($row->total_lembur_menit, 60) }}j {{ $row->total_lembur_menit % 60 }}m</td>
                            <td class="px-4 py-3.5 text-center font-mono text-gray-600">{{ $row->total_izin_cuti }}</td>
                            <td class="px-4 py-3.5 text-center font-mono {{ $row->total_alpa > 0 ? 'text-rose-600 font-bold' : 'text-gray-400' }}">
                                {{ $row->total_alpa }}
                            </td>
                            <td class="px-4 py-3.5 text-center font-mono font-bold">{{ $row->persentase_kehadiran }}%</td>
                            <td class="px-4 py-3.5 text-center font-mono font-black text-sm {{ $row->skor_kedisiplinan >= 85 ? 'text-emerald-600' : ($row->skor_kedisiplinan >= 70 ? 'text-amber-600' : 'text-rose-600') }}">
                                {{ number_format($row->skor_kedisiplinan, 1) }}
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                @php
                                    $badgeClass = match($row->predikat) {
                                        'Sangat Baik' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'Baik' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'Cukup' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'Kurang' => 'bg-rose-50 text-rose-700 border-rose-200',
                                        default => 'bg-red-100 text-red-800 border-red-300',
                                    };
                                @endphp
                                <span class="inline-block text-[10px] font-bold px-2 py-0.5 rounded-full border {{ $badgeClass }}">
                                    {{ $row->predikat }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="px-5 py-8 text-center text-gray-400 text-xs">
                                Belum ada data penilaian yang tersimpan. Klik "Hitung Ulang Skor" untuk memproses data.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

