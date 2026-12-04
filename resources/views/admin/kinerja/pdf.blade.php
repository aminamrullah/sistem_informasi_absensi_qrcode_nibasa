<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kinerja & Kedisiplinan Karyawan - Nibasa Daycare</title>
    <style>
        body { font-family: 'Helvetica', Arial, sans-serif; font-size: 11px; color: #1f2937; margin: 0; padding: 10px; }
        .header { text-align: center; border-bottom: 2px solid #db2777; padding-bottom: 8px; margin-bottom: 15px; }
        .header h1 { font-size: 16px; margin: 0; color: #831843; text-transform: uppercase; }
        .header h2 { font-size: 12px; margin: 3px 0; color: #4b5563; font-weight: normal; }
        .header p { font-size: 10px; margin: 0; color: #6b7280; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #fce7f3; color: #831843; font-weight: bold; font-size: 9px; text-transform: uppercase; padding: 6px 4px; border: 1px solid #f9a8d4; text-align: center; }
        td { padding: 5px 4px; border: 1px solid #e5e7eb; font-size: 10px; }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .font-mono { font-family: monospace; }
        
        .badge { display: inline-block; padding: 2px 5px; border-radius: 4px; font-size: 8px; font-weight: bold; }
        .badge-sangat-baik { background: #d1fae5; color: #065f46; }
        .badge-baik { background: #dbeafe; color: #1e40af; }
        .badge-cukup { background: #fef3c7; color: #92400e; }
        .badge-kurang { background: #fee2e2; color: #991b1b; }
        
        .footer { margin-top: 30px; }
        .signature-box { float: right; width: 220px; text-align: center; }
    </style>
</head>
<body>

    <div class="header">
        <h1>NIBASA SHIBYAN DAYCARE</h1>
        <h2>Laporan Evaluasi & Rekapitulasi Kedisiplinan Karyawan</h2>
        <p>Periode: {{ \Carbon\Carbon::create(null, $bulan)->translatedFormat('F') }} {{ $tahun }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">Rank</th>
                <th width="20%">Nama Karyawan / NIP</th>
                <th width="10%">Jabatan</th>
                <th width="7%">Hadir</th>
                <th width="8%">Telat (x)</th>
                <th width="9%">Total Telat</th>
                <th width="9%">Lembur</th>
                <th width="7%">Izin/Cuti</th>
                <th width="6%">Alpa</th>
                <th width="9%">Kehadiran</th>
                <th width="10%">Skor Akhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($semua as $row)
            <tr>
                <td class="text-center font-bold font-mono">#{{ $row->peringkat }}</td>
                <td class="text-left font-bold">
                    {{ $row->karyawan->nama_lengkap }}<br>
                    <span style="font-size: 8px; color: #6b7280; font-weight: normal;">{{ $row->karyawan->nik }}</span>
                </td>
                <td class="text-center">{{ ucfirst($row->karyawan->jabatan) }}</td>
                <td class="text-center font-mono">{{ $row->total_hadir }}</td>
                <td class="text-center font-mono">{{ $row->total_terlambat_frekuensi }}</td>
                <td class="text-center font-mono">{{ $row->total_terlambat_menit }} m</td>
                <td class="text-center font-mono">{{ intdiv($row->total_lembur_menit, 60) }}j {{ $row->total_lembur_menit % 60 }}m</td>
                <td class="text-center font-mono">{{ $row->total_izin_cuti }}</td>
                <td class="text-center font-mono">{{ $row->total_alpa }}</td>
                <td class="text-center font-bold font-mono">{{ $row->persentase_kehadiran }}%</td>
                <td class="text-center font-bold font-mono" style="font-size: 11px;">
                    {{ number_format($row->skor_kedisiplinan, 1) }}
                    <div style="font-size: 8px; color: #db2777;">({{ $row->predikat }})</div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div class="signature-box">
            <p style="margin-bottom: 50px;">
                Jakarta, {{ now()->translatedFormat('d F Y') }}<br>
                Kepala Sekolah Nibasa Shibyan
            </p>
            <p class="font-bold">( .................................................. )</p>
        </div>
    </div>

</body>
</html>

