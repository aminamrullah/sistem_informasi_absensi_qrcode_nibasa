<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <title>Laporan Absensi - {{ $namaBulan }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            color: #1e293b;
            background: #fff;
            line-height: 1.4;
        }

        /* ===== HEADER ===== */
        .header {
            padding: 20px 20px 15px;
            border-bottom: 3px solid #db2777;
            margin-bottom: 15px;
        }
        .header-inner {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
        }
        .logo-area {}
        .org-name {
            font-size: 16px;
            font-weight: bold;
            color: #db2777;
            letter-spacing: 0.5px;
        }
        .org-sub {
            font-size: 10px;
            color: #64748b;
            margin-top: 2px;
        }
        .doc-info {
            text-align: right;
        }
        .doc-title {
            font-size: 13px;
            font-weight: bold;
            color: #1e293b;
        }
        .doc-meta {
            font-size: 9px;
            color: #64748b;
            margin-top: 3px;
        }

        /* ===== SUMMARY CARDS ===== */
        .summary-row {
            display: flex;
            gap: 8px;
            margin-bottom: 15px;
        }
        .summary-card {
            flex: 1;
            border: 1px solid #fce7f3;
            border-radius: 8px;
            padding: 10px 12px;
            text-align: center;
        }
        .summary-card.hadir   { border-top: 3px solid #22c55e; }
        .summary-card.terlambat { border-top: 3px solid #f59e0b; }
        .summary-card.izin    { border-top: 3px solid #3b82f6; }
        .summary-card.alpha   { border-top: 3px solid #ef4444; }
        .summary-card.total   { border-top: 3px solid #ec4899; }
        .summary-num {
            font-size: 18px;
            font-weight: bold;
            color: #1e293b;
        }
        .summary-label {
            font-size: 8px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 2px;
        }

        /* ===== TABLE ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }
        thead tr {
            background-color: #db2777;
            color: #fff;
        }
        thead th {
            padding: 7px 8px;
            text-align: left;
            font-weight: bold;
            font-size: 8.5px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        thead th:first-child { border-radius: 6px 0 0 6px; }
        thead th:last-child  { border-radius: 0 6px 6px 0; }
        tbody tr { border-bottom: 1px solid #fdf2f8; }
        tbody tr:nth-child(even) td { background-color: #fdf2f8; }
        tbody td {
            padding: 6px 8px;
            color: #334155;
            vertical-align: middle;
        }
        .td-num { text-align: center; color: #94a3b8; font-size: 8px; }
        .td-mono { font-family: 'DejaVu Sans Mono', 'Courier New', monospace; }
        .td-name { font-weight: bold; color: #1e293b; }

        /* ===== BADGES ===== */
        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 20px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .badge-hadir     { background: #dcfce7; color: #15803d; }
        .badge-terlambat { background: #fef3c7; color: #b45309; }
        .badge-izin      { background: #dbeafe; color: #1d4ed8; }
        .badge-alpha     { background: #fee2e2; color: #dc2626; }
        .badge-default   { background: #fdf2f8; color: #9d174d; }

        /* ===== FOOTER ===== */
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #fce7f3;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .footer-left { font-size: 8px; color: #94a3b8; }
        .footer-right { text-align: right; }
        .sign-area { font-size: 9px; color: #475569; }
        .sign-line {
            margin-top: 35px;
            border-top: 1px solid #94a3b8;
            width: 120px;
            text-align: center;
            padding-top: 3px;
            font-size: 8px;
            color: #64748b;
        }

        /* ===== EMPTY STATE ===== */
        .empty-row td {
            padding: 20px;
            text-align: center;
            color: #94a3b8;
            font-style: italic;
        }
    </style>
</head>
<body>

    {{-- HEADER --}}
    <div class="header">
        <div class="header-inner">
            <div class="logo-area">
                <img src="{{ public_path('logo.jpg') }}" alt="Logo" style="width:50px;height:50px;border-radius:8px;object-fit:cover;margin-bottom:6px;">
                <div class="org-name">NIBASA SHIBYAN DAYCARE</div>
                <div class="org-sub">Laporan Rekap Absensi Karyawan &amp; Guru</div>
            </div>
            <div class="doc-info">
                <div class="doc-title">LAPORAN ABSENSI</div>
                <div class="doc-meta">Periode: <strong>{{ $namaBulan }}</strong></div>
                <div class="doc-meta">Dicetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
            </div>
        </div>
    </div>

    {{-- SUMMARY CARDS --}}
    @php
        $totalHadir     = $absensi->where('status', 'hadir')->count();
        $totalTerlambat = $absensi->where('status', 'terlambat')->count();
        $totalIzin      = $absensi->where('status', 'izin')->count();
        $totalAlpha     = $absensi->where('status', 'alpha')->count();
        $totalAll       = $absensi->count();
    @endphp
    <div class="summary-row">
        <div class="summary-card total">
            <div class="summary-num">{{ $totalAll }}</div>
            <div class="summary-label">Total Record</div>
        </div>
        <div class="summary-card hadir">
            <div class="summary-num">{{ $totalHadir }}</div>
            <div class="summary-label">Hadir</div>
        </div>
        <div class="summary-card terlambat">
            <div class="summary-num">{{ $totalTerlambat }}</div>
            <div class="summary-label">Terlambat</div>
        </div>
        <div class="summary-card izin">
            <div class="summary-num">{{ $totalIzin }}</div>
            <div class="summary-label">Izin</div>
        </div>
        <div class="summary-card alpha">
            <div class="summary-num">{{ $totalAlpha }}</div>
            <div class="summary-label">Alpha</div>
        </div>
    </div>

    {{-- TABLE --}}
    <table>
        <thead>
            <tr>
                <th style="width:22px">No</th>
                <th style="width:55px">Tanggal</th>
                <th>Nama</th>
                <th style="width:50px">NIK</th>
                <th style="width:40px">Jabatan</th>
                <th style="width:45px">Shift</th>
                <th style="width:35px">Masuk</th>
                <th style="width:35px">Keluar</th>
                <th style="width:35px">Durasi</th>
                <th style="width:50px">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($absensi as $i => $abs)
            <tr>
                <td class="td-num">{{ $i + 1 }}</td>
                <td class="td-mono">{{ $abs->tanggal->format('d/m/Y') }}</td>
                <td class="td-name">{{ $abs->karyawan->nama_lengkap }}</td>
                <td class="td-mono" style="font-size:8px">{{ $abs->karyawan->nik }}</td>
                <td>{{ ucfirst($abs->karyawan->jabatan) }}</td>
                <td>{{ $abs->shift?->nama_shift ?? '-' }}</td>
                <td class="td-mono">{{ $abs->waktu_masuk?->format('H:i') ?? '-' }}</td>
                <td class="td-mono">{{ $abs->waktu_keluar?->format('H:i') ?? '-' }}</td>
                <td class="td-mono">
                    @if($abs->durasi_menit)
                        {{ intdiv($abs->durasi_menit, 60) }}j{{ $abs->durasi_menit % 60 > 0 ? ' ' . ($abs->durasi_menit % 60) . 'm' : '' }}
                    @else-@endif
                </td>
                <td>
                    @php
                        $badgeMap = [
                            'hadir'     => 'badge-hadir',
                            'terlambat' => 'badge-terlambat',
                            'izin'      => 'badge-izin',
                            'alpha'     => 'badge-alpha',
                        ];
                        $badgeClass = $badgeMap[$abs->status] ?? 'badge-default';
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ ucfirst($abs->status) }}</span>
                </td>
            </tr>
            @empty
            <tr class="empty-row">
                <td colspan="10">Tidak ada data absensi untuk periode ini</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        <div class="footer-left">
            Total {{ $totalAll }} record &bull; Hadir {{ $totalHadir }} &bull; Terlambat {{ $totalTerlambat }} &bull; Izin {{ $totalIzin }} &bull; Alpha {{ $totalAlpha }}<br>
            Dokumen ini dibuat secara otomatis oleh Sistem Absensi Nibasa Shibyan Daycare
        </div>
        <div class="footer-right">
            <div class="sign-area">
                Mengetahui,<br>
                Pimpinan Nibasa Shibyan Daycare
                <div class="sign-line">( __________________ )</div>
            </div>
        </div>
    </div>

</body>
</html>
