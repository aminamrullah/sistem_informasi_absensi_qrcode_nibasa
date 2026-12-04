@extends('layouts.app')
@section('title', 'Presensi Scan QR Meja TU')

@push('styles')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<style>
    /* Custom QR reader styling */
    #qr-reader {
        border: none !important;
        width: 100% !important;
    }
    #qr-reader img { display: none !important; }
    #qr-reader__scan_region {
        border-radius: 1.25rem !important;
        overflow: hidden !important;
        background: #000 !important;
    }
    #qr-reader video {
        border-radius: 1.25rem !important;
        object-fit: cover !important;
    }
    #qr-reader__dashboard { display: none !important; }

    /* Laser scanline animation */
    @keyframes scanline {
        0% { top: 5%; opacity: 0.8; }
        50% { top: 90%; opacity: 1; }
        100% { top: 5%; opacity: 0.8; }
    }
    .laser-line {
        position: absolute;
        left: 5%;
        right: 5%;
        height: 2px;
        background: linear-gradient(90deg, transparent, #ec4899, #f472b6, #ec4899, transparent);
        box-shadow: 0 0 12px #ec4899, 0 0 4px #f472b6;
        animation: scanline 2.2s ease-in-out infinite;
        z-index: 10;
        pointer-events: none;
    }
    @keyframes pulse-ring {
        0% { transform: scale(0.95); opacity: 0.8; }
        50% { transform: scale(1.05); opacity: 0.4; }
        100% { transform: scale(0.95); opacity: 0.8; }
    }
    .corner-bracket {
        position: absolute;
        width: 24px;
        height: 24px;
        border-color: #ec4899;
        pointer-events: none;
        z-index: 10;
    }
</style>
@endpush

@section('content')
<div class="max-w-md mx-auto">

    {{-- Header Kartu Status --}}
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-200 mb-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-500 to-pink-600 text-white flex items-center justify-center font-bold text-sm shadow-sm shadow-pink-500/30 overflow-hidden">
                    @if($karyawan->foto_url)
                        <img src="{{ $karyawan->foto_url }}" alt="{{ $karyawan->nama_lengkap }}" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr($karyawan->nama_lengkap, 0, 1)) }}
                    @endif
                </div>
                <div>
                    <h2 class="text-sm font-bold text-gray-900 leading-tight">{{ $karyawan->nama_lengkap }}</h2>
                    <p class="text-xs text-gray-500 font-medium">NIP: {{ $karyawan->nik }} • {{ ucfirst($karyawan->jabatan) }}</p>
                </div>
            </div>
            <div class="text-right">
                <div id="live-time" class="font-mono text-sm font-bold text-pink-600">--:--:--</div>
                <div class="text-[10px] text-gray-400 font-medium">{{ now()->translatedFormat('d M Y') }}</div>
            </div>
        </div>

        {{-- Indikator Status Absensi Hari Ini --}}
        <div class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
            <span class="text-gray-500">Status Hari Ini:</span>
            @if(!$absensiHariIni)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/60">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                    Belum Absen Masuk
                </span>
            @elseif($absensiHariIni->waktu_masuk && !$absensiHariIni->waktu_keluar)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/60">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span>
                    Sudah Masuk ({{ $absensiHariIni->waktu_masuk->format('H:i') }}) • Siap Absen Pulang
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Selesai ({{ $absensiHariIni->waktu_masuk->format('H:i') }} - {{ $absensiHariIni->waktu_keluar->format('H:i') }})
                </span>
            @endif
        </div>
    </div>

    {{-- Indikator Status GPS --}}
    <div id="gps-status-card" class="bg-gray-100 rounded-xl px-3.5 py-2.5 flex items-center gap-2.5 text-xs font-medium text-gray-700 mb-4 transition-all duration-300">
        <div id="gps-spinner" class="w-3.5 h-3.5 border-2 border-pink-500 border-t-transparent rounded-full animate-spin flex-shrink-0"></div>
        <div id="gps-status-text" class="flex-1 truncate">Mendeteksi koordinat GPS ponsel...</div>
        <div id="gps-accuracy" class="text-[10px] font-mono font-semibold px-2 py-0.5 rounded-md bg-white text-gray-600 border border-gray-200">±--m</div>
    </div>

    {{-- Scanner Camera Container --}}
    <div class="relative bg-black rounded-3xl overflow-hidden shadow-xl shadow-pink-950/10 border-2 border-pink-500/30 aspect-square max-w-[380px] mx-auto">
        {{-- Stream Kamera --}}
        <div id="qr-reader" class="w-full h-full"></div>

        {{-- Sudut Bingkai Viewfinder --}}
        <div class="corner-bracket top-4 left-4 border-t-2 border-l-2 rounded-tl-lg"></div>
        <div class="corner-bracket top-4 right-4 border-t-2 border-r-2 rounded-tr-lg"></div>
        <div class="corner-bracket bottom-4 left-4 border-b-2 border-l-2 rounded-bl-lg"></div>
        <div class="corner-bracket bottom-4 right-4 border-b-2 border-r-2 rounded-br-lg"></div>

        {{-- Laser garis pemindai --}}
        <div class="laser-line"></div>

        {{-- Petunjuk Overlay --}}
        <div class="absolute bottom-3 inset-x-0 text-center pointer-events-none z-10">
            <span class="inline-block bg-black/60 backdrop-blur-md text-white text-[11px] font-medium px-3 py-1 rounded-full border border-white/20">
                Arahkan ke QR Code di Nibasa
            </span>
        </div>
    </div>

    {{-- Kontrol Kamera --}}
    <div class="flex items-center justify-center gap-3 mt-4">
        <button id="btn-switch-camera" type="button"
            class="inline-flex items-center gap-1.5 bg-white text-gray-700 hover:text-pink-600 border border-gray-200 hover:border-pink-200 text-xs font-semibold px-3.5 py-2 rounded-xl shadow-sm transition active:scale-95">
            <svg class="w-4 h-4 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            Putar Kamera
        </button>

        <button id="btn-flashlight" type="button" style="display:none;"
            class="inline-flex items-center gap-1.5 bg-white text-gray-700 hover:text-pink-600 border border-gray-200 hover:border-pink-200 text-xs font-semibold px-3.5 py-2 rounded-xl shadow-sm transition active:scale-95">
            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            Flash
        </button>

        <!-- <a href="{{ route('karyawan.dashboard') }}"
            class="inline-flex items-center gap-1.5 bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-semibold px-3.5 py-2 rounded-xl transition active:scale-95">
            Kembali
        </a> -->
    </div>

    {{-- Keterangan Meja TU --}}
    @if($lokasiKantor)
    <div class="mt-5 p-3.5 bg-pink-50/60 rounded-2xl border border-pink-100 flex items-start gap-3 text-xs text-pink-900">
        <svg class="w-4 h-4 text-pink-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div>
            <div class="font-bold text-pink-950">{{ $lokasiKantor->nama_lokasi }}</div>
            <div class="text-[11px] text-pink-800/80 mt-0.5">
                Pastikan Anda berada di Nibasa. Toleransi radius presensi maksimal {{ $lokasiKantor->radius_meter }} meter.
            </div>
        </div>
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
// Live Clock
function updateClock() {
    const el = document.getElementById('live-time');
    if (el) el.textContent = new Date().toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit', second:'2-digit'});
}
setInterval(updateClock, 1000); updateClock();

// Audio Beep Generator (Web Audio API)
function playBeep(freq = 880, duration = 0.15) {
    try {
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.connect(gain);
        gain.connect(audioCtx.destination);
        osc.frequency.value = freq;
        osc.type = 'sine';
        gain.gain.setValueAtTime(0.3, audioCtx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + duration);
        osc.start();
        osc.stop(audioCtx.currentTime + duration);
    } catch(e) {}
}

function playSuccessTone() {
    playBeep(784, 0.1);
    setTimeout(() => playBeep(1046, 0.2), 120);
    if ('vibrate' in navigator) navigator.vibrate([100, 50, 150]);
}

// Global State
let html5QrCode = null;
let currentFacingMode = "environment";
let userLatitude = null;
let userLongitude = null;
let userAccuracy = null;
let isProcessingScan = false;
let torchOn = false;

// 1. Geolocation Tracking
function initGeolocation() {
    const statusCard = document.getElementById('gps-status-card');
    const statusText = document.getElementById('gps-status-text');
    const accuracyBadge = document.getElementById('gps-accuracy');
    const spinner = document.getElementById('gps-spinner');

    if (!('geolocation' in navigator)) {
        statusCard.className = "bg-red-50 text-red-700 border border-red-200 rounded-xl px-3.5 py-2.5 flex items-center gap-2 text-xs font-medium mb-4";
        statusText.textContent = "Browser ini tidak mendukung GPS Geolocation.";
        spinner.style.display = 'none';
        return;
    }

    const geoOptions = {
        enableHighAccuracy: true,
        timeout: 10000,
        maximumAge: 5000
    };

    navigator.geolocation.watchPosition(
        (pos) => {
            userLatitude = pos.coords.latitude;
            userLongitude = pos.coords.longitude;
            userAccuracy = Math.round(pos.coords.accuracy);

            statusCard.className = "bg-emerald-50 text-emerald-800 border border-emerald-200/70 rounded-xl px-3.5 py-2.5 flex items-center gap-2.5 text-xs font-medium mb-4";
            statusText.textContent = "GPS Terhubung • Siap Presensi";
            accuracyBadge.textContent = "±" + userAccuracy + "m";
            accuracyBadge.className = "text-[10px] font-mono font-bold px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 border border-emerald-200";
            spinner.style.display = 'none';
        },
        (err) => {
            statusCard.className = "bg-amber-50 text-amber-800 border border-amber-200/70 rounded-xl px-3.5 py-2.5 flex items-center gap-2.5 text-xs font-medium mb-4";
            statusText.textContent = "Izinkan akses lokasi GPS pada browser HP Anda.";
            accuracyBadge.textContent = "GPS Off";
            accuracyBadge.className = "text-[10px] font-mono font-bold px-2 py-0.5 rounded-md bg-amber-100 text-amber-800 border border-amber-200";
            spinner.style.display = 'none';
        },
        geoOptions
    );
}

// 2. Camera Scanner Initialization
function startCamera() {
    if (html5QrCode) {
        html5QrCode.stop().then(() => initScannerInstance()).catch(() => initScannerInstance());
    } else {
        initScannerInstance();
    }
}

function initScannerInstance() {
    html5QrCode = new Html5Qrcode("qr-reader");

    const config = {
        fps: 15,
        qrbox: { width: 250, height: 250 },
        aspectRatio: 1.0,
        showTorchButtonIfSupported: true
    };

    html5QrCode.start(
        { facingMode: currentFacingMode },
        config,
        onScanSuccess,
        (errorMessage) => { /* ignore per-frame scan errors */ }
    ).then(() => {
        // Cek torch support
        try {
            const track = html5QrCode.getRunningTrackCameraCapabilities();
            if (track && track.torchFeature().isSupported()) {
                document.getElementById('btn-flashlight').style.display = 'inline-flex';
            }
        } catch(e) {}
    }).catch(err => {
        Swal.fire({
            icon: 'error',
            title: 'Kamera Gagal Dibuka',
            text: 'Pastikan Anda telah memberikan izin akses kamera pada browser ponsel ini.',
            confirmButtonColor: '#ec4899'
        });
    });
}

// 3. Scan Callback & Request to Backend
function onScanSuccess(decodedText, decodedResult) {
    if (isProcessingScan) return;
    isProcessingScan = true;

    playSuccessTone();

    sendAbsensiRequest(decodedText, false);
}

function sendAbsensiRequest(qrToken, konfirmasiPulang) {
    Swal.fire({
        title: 'Memvalidasi Presensi...',
        html: '<p class="text-sm text-gray-500">Memeriksa token QR Code dan koordinat lokasi...</p>',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });

    fetch("{{ route('karyawan.absensi.proses') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json"
        },
        body: JSON.stringify({
            qr_token: qrToken,
            latitude: userLatitude,
            longitude: userLongitude,
            konfirmasi_pulang: konfirmasiPulang
        })
    })
    .then(async res => {
        const data = await res.json();
        return { ok: res.ok, status: res.status, data: data };
    })
    .then(({ ok, status, data }) => {
        // Kasus: Butuh konfirmasi pulang lebih awal
        if (data.type === 'konfirmasi_pulang' && data.needs_confirmation) {
            Swal.fire({
                title: 'Konfirmasi Pulang',
                text: data.message,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ec4899',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Absen Pulang',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((res) => {
                if (res.isConfirmed) {
                    sendAbsensiRequest(qrToken, true);
                } else {
                    isProcessingScan = false;
                }
            });
            return;
        }

        if (ok && data.success) {
            Swal.fire({
                icon: 'success',
                title: data.type === 'masuk' ? 'Absen Masuk Berhasil!' : 'Absen Pulang Berhasil!',
                text: data.message,
                timer: 3000,
                timerProgressBar: true,
                confirmButtonColor: '#ec4899',
                confirmButtonText: 'Lihat Dashboard'
            }).then(() => {
                window.location.href = "{{ route('karyawan.dashboard') }}";
            });
        } else {
            Swal.fire({
                icon: data.type === 'out_of_radius' ? 'warning' : 'error',
                title: data.type === 'out_of_radius' ? 'Di Luar Radius Nibasa' : 'Gagal Presensi',
                text: data.message || 'Terjadi kesalahan saat memproses absensi.',
                confirmButtonColor: '#ec4899',
                confirmButtonText: 'Coba Lagi'
            }).then(() => {
                isProcessingScan = false;
            });
        }
    })
    .catch(err => {
        Swal.fire({
            icon: 'error',
            title: 'Koneksi Terganggu',
            text: 'Gagal terhubung ke server. Periksa jaringan internet Anda.',
            confirmButtonColor: '#ec4899'
        }).then(() => {
            isProcessingScan = false;
        });
    });
}

// 4. Switch Camera Button
document.getElementById('btn-switch-camera')?.addEventListener('click', () => {
    currentFacingMode = (currentFacingMode === "environment") ? "user" : "environment";
    startCamera();
});

// 5. Flashlight Button
document.getElementById('btn-flashlight')?.addEventListener('click', () => {
    if (html5QrCode) {
        try {
            torchOn = !torchOn;
            html5QrCode.applyVideoConstraints({
                advanced: [{ torch: torchOn }]
            });
        } catch(e) {}
    }
});

// Start on load
document.addEventListener('DOMContentLoaded', () => {
    initGeolocation();
    startCamera();
});
</script>
@endpush

