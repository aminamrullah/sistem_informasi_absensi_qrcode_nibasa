<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Tagihan Bulanan {{ $bulan }}/{{ $tahun }}</title>
    <style>
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 10px; color: #1e293b; }
        .header { border-bottom: 3px solid #db2777; padding-bottom: 10px; margin-bottom: 14px; }
        .title { font-size: 16px; font-weight: bold; color: #db2777; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #db2777; color: #fff; text-align: left; padding: 6px; font-size: 9px; }
        td { border-bottom: 1px solid #e2e8f0; padding: 6px; font-size: 9px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Nibasa Shibyan Daycare — Laporan Tagihan SPP Bulanan</div>
        <div>Periode: Bulan {{ $bulan }} Tahun {{ $tahun }}</div>
    </div>
    <table>
        <thead>
            <tr><th>Kode Invoice</th><th>Nama Anak</th><th>Orang Tua</th><th>Paket</th><th>Total Tagihan</th><th>Jatuh Tempo</th><th>Status</th></tr>
        </thead>
        <tbody>
            @foreach($tagihanList as $t)
            <tr>
                <td>{{ $t->kode_tagihan }}</td>
                <td>{{ $t->anak?->nama_lengkap }}</td>
                <td>{{ $t->orangTua?->nama_lengkap }}</td>
                <td>{{ ucfirst($t->paket_layanan) }}</td>
                <td>Rp {{ number_format($t->total_tagihan, 0, ',', '.') }}</td>
                <td>{{ $t->tanggal_jatuh_tempo->format('d/m/Y') }}</td>
                <td>{{ strtoupper(str_replace('_', ' ', $t->status)) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

