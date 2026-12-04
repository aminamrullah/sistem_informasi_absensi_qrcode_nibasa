<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Standee QR Code  - {{ $lokasi->nama_lokasi }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media print {
            body { background: transparent; padding: 0; }
            .no-print { display: none !important; }
            .standee-card { box-shadow: none !important; border: 2px solid #ec4899 !important; }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-center p-4">

    <div class="no-print mb-4 flex items-center gap-3">
        <button onclick="window.print()" class="bg-pink-600 hover:bg-pink-700 text-white text-xs font-bold px-4 py-2 rounded-xl shadow-md transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Cetak Standee (Print / PDF)
        </button>
        <button onclick="window.close()" class="bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-semibold px-4 py-2 rounded-xl transition">
            Tutup
        </button>
    </div>

    {{-- Standee Template (Ukuran Standar A6/Akrilik Meja) --}}
    <div class="standee-card bg-white w-[380px] rounded-3xl p-6 text-center border-4 border-pink-500 shadow-2xl relative overflow-hidden">
        {{-- Banner Hiasan Atas --}}
        <div class="absolute top-0 inset-x-0 h-3 bg-gradient-to-r from-pink-600 via-rose-500 to-pink-500"></div>

        <div class="mt-2 mb-3">
            <div class="inline-block bg-pink-100 text-pink-700 font-extrabold text-[10px] uppercase tracking-widest px-3 py-1 rounded-full mb-2">
                Presensi Mandiri Guru & Karyawan
            </div>
            <h1 class="text-xl font-black text-gray-900 tracking-tight">NIBASA SHIBYAN DAYCARE</h1>
            <p class="text-xs text-gray-500 font-semibold">{{ $lokasi->nama_lokasi }}</p>
        </div>

        {{-- Frame QR Code --}}
        <div class="my-4 bg-gradient-to-b from-pink-50 to-white p-4 rounded-2xl border-2 border-dashed border-pink-300 inline-block">
            <div class="bg-white p-3 rounded-xl shadow-md inline-block">
                {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(230)->margin(1)->generate($lokasi->qr_token) !!}
            </div>
        </div>

        {{-- Panduan Singkat --}}
        <div class="bg-pink-50/80 rounded-2xl p-3.5 border border-pink-100 text-left text-xs text-pink-950 mb-4">
            <div class="font-bold mb-1 flex items-center gap-1.5 text-pink-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Petunjuk Presensi:
            </div>
            <ol class="list-decimal pl-4 space-y-0.5 text-[11px] text-pink-900/90 font-medium">
                <li>Buka aplikasi Nibasa di ponsel Anda.</li>
                <li>Pilih menu <strong>"Scan QR Code"</strong>.</li>
                <li>Arahkan kamera HP ke QR Code ini.</li>
                <li>Presensi Masuk / Pulang otomatis tercatat.</li>
            </ol>
        </div>

        <!-- <div class="text-[10px] text-gray-400 font-mono tracking-wider">
            Token ID: {{ $lokasi->qr_token }}
        </div> -->
    </div>

</body>
</html>

