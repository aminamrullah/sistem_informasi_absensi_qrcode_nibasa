<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $tagihan->kode_tagihan }}</title>
    <style>
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11px; color: #1e293b; }
        .header { border-bottom: 3px solid #db2777; padding-bottom: 12px; margin-bottom: 18px; }
        .brand { font-size: 18px; font-weight: bold; color: #db2777; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: #fdf2f8; color: #9d174d; text-align: left; padding: 8px; border-bottom: 2px solid #fbcfe8; }
        td { padding: 8px; border-bottom: 1px solid #e2e8f0; }
        .total { font-size: 14px; font-weight: bold; color: #db2777; margin-top: 16px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">Nibasa Shibyan Daycare — INVOICE TAGIHAN SPP</div>
        <div>Kode Invoice: <strong>{{ $tagihan->kode_tagihan }}</strong> | Status: <strong>{{ strtoupper(str_replace('_', ' ', $tagihan->status)) }}</strong></div>
    </div>
    <p><strong>Orang Tua/Wali:</strong> {{ $tagihan->orangTua?->nama_lengkap }} ({{ $tagihan->orangTua?->no_hp }})</p>
    <p><strong>Nama Anak:</strong> {{ $tagihan->anak?->nama_lengkap }} ({{ $tagihan->anak?->kode_anak }})</p>
    <p><strong>Periode:</strong> Bulan {{ $tagihan->bulan }} Tahun {{ $tagihan->tahun }} | <strong>Jatuh Tempo:</strong> {{ $tagihan->tanggal_jatuh_tempo->format('d F Y') }}</p>

    <table>
        <thead><tr><th>Deskripsi Layanan</th><th>Nominal</th></tr></thead>
        <tbody>
            <tr><td>Paket Layanan {{ ucfirst($tagihan->paket_layanan) }}</td><td>Rp {{ number_format($tagihan->nominal, 0, ',', '.') }}</td></tr>
            <tr><td>Biaya Tambahan / Kegiatan</td><td>Rp {{ number_format($tagihan->biaya_tambahan, 0, ',', '.') }}</td></tr>
        </tbody>
    </table>
    <div class="total">Total Tagihan: Rp {{ number_format($tagihan->total_tagihan, 0, ',', '.') }}</div>
</body>
</html>

