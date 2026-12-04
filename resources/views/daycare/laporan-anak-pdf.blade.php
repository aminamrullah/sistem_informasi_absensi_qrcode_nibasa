<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Perkembangan Anak - {{ $anak->kode_anak }}</title>
    <style>
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11px; color: #1e293b; }
        .header { border-bottom: 3px solid #db2777; padding-bottom: 10px; margin-bottom: 16px; }
        .title { font-size: 16px; font-weight: bold; color: #db2777; }
        .sub { font-size: 10px; color: #64748b; }
        h3 { margin-top: 16px; margin-bottom: 6px; font-size: 12px; color: #be185d; border-bottom: 1px solid #fbcfe8; padding-bottom: 3px; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; font-size: 10px; }
        th { background: #db2777; color: #fff; text-align: left; padding: 6px; }
        td { border-bottom: 1px solid #e2e8f0; padding: 6px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Nibasa Shibyan Daycare — Laporan Buku Penghubung & Tumbuh Kembang</div>
        <div class="sub">Anak: <strong>{{ $anak->nama_lengkap }}</strong> ({{ $anak->kode_anak }}) | Orang Tua: {{ $anak->orangTua?->nama_lengkap }} | Paket: {{ ucfirst($anak->paket_layanan) }}</div>
    </div>

    <h3>1. Riwayat Pengukuran Tumbuh Kembang</h3>
    <table>
        <thead><tr><th>Tanggal</th><th>Usia (bln)</th><th>Berat (kg)</th><th>Tinggi (cm)</th><th>Status Gizi</th><th>Catatan</th></tr></thead>
        <tbody>
            @forelse($anak->tumbuhKembang as $tk)
                <tr>
                    <td>{{ $tk->tanggal_ukur->format('d/m/Y') }}</td>
                    <td>{{ $tk->usia_bulan }}</td>
                    <td>{{ $tk->berat_badan_kg }}</td>
                    <td>{{ $tk->tinggi_badan_cm }}</td>
                    <td>{{ str_replace('_', ' ', $tk->status_gizi) }}</td>
                    <td>{{ $tk->catatan_perkembangan ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada data pengukuran.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>2. Catatan Buku Penghubung Terbaru</h3>
    <table>
        <thead><tr><th>Tanggal & Jam</th><th>Kategori</th><th>Judul</th><th>Mood</th><th>Deskripsi</th></tr></thead>
        <tbody>
            @forelse($anak->aktivitasAnak as $akt)
                <tr>
                    <td>{{ $akt->tanggal->format('d/m/Y') }} {{ $akt->waktu }}</td>
                    <td>{{ ucfirst($akt->kategori) }}</td>
                    <td>{{ $akt->judul }}</td>
                    <td>{{ ucfirst($akt->mood) }}</td>
                    <td>{{ $akt->deskripsi }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada catatan aktivitas.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

