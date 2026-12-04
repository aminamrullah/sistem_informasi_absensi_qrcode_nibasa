@extends('layouts.app')
@section('title', 'Scan QR Presensi Siswa')

@push('styles')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<style>
    #qr-reader-ortu { border: none !important; width: 100% !important; }
    #qr-reader-ortu img { display: none !important; }
    #qr-reader-ortu__scan_region { border-radius: 1.25rem !important; overflow: hidden !important; background: #000 !important; }
    #qr-reader-ortu video { border-radius: 1.25rem !important; object-fit: cover !important; }
    #qr-reader-ortu__dashboard { display: none !important; }
    @keyframes scanline-ortu {
        0% { top: 5%; opacity: 0.8; }
        50% { top: 90%; opacity: 1; }
        100% { top: 5%; opacity: 0.8; }
    }
    .laser-line-ortu {
        position: absolute;
        left: 5%;
        right: 5%;
        height: 2px;
        background: linear-gradient(90deg, transparent, #ec4899, #f472b6, #ec4899, transparent);
        box-shadow: 0 0 12px #ec4899, 0 0 4px #f472b6;
        animation: scanline-ortu 2.2s ease-in-out infinite;
        z-index: 10;
        pointer-events: none;
    }
</style>
@endpush

@section('content')
<div class="max-w-md mx-auto">
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-200 mb-4 flex items-center justify-between">
        <div>
            <h2 class="text-sm font-bold text-gray-900">Scan QR Pintu Masuk Nibasa</h2>
            <p class="text-xs text-gray-500">Orang Tua: {{ $orangTua?->nama_lengkap ?? auth()->user()->name }}</p>
        </div>
        <div class="text-right">
            <div id="live-time-ortu" class="font-mono text-sm font-bold text-pink-600">--:--:--</div>
            <div class="text-[10px] text-gray-400">{{ now()->translatedFormat('d M Y') }}</div>
        </div>
    </div>

    @if($anakList->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 p-6 text-center text-sm text-gray-500">
            Belum ada data siswa aktif yang terhubung dengan akun Anda.
        </div>
    @else
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-200 mb-4 space-y-3" x-data="ortuQrScanner()" x-init="initScanner()">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Pilih Siswa</label>
                <select x-model="anakId" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                    @foreach($anakList as $anak)
                        @php $p = $presensiHariIni->get($anak->id); @endphp
                        <option value="{{ $anak->id }}">
                            {{ $anak->nama_lengkap }}
                            ({{ $p?->jam_jemput ? 'Sudah Dijemput ' . $p->jam_jemput : ($p?->jam_datang ? 'Sudah Masuk ' . $p->jam_datang . ' - Siap Jemput' : 'Belum Absen Masuk') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Suhu Anak (°C, opsional)</label>
                    <input type="number" step="0.1" x-model="suhuTubuh" placeholder="36.5" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Pengantar / Penjemput</label>
                    <input type="text" x-model="pengantarPenjemput" placeholder="{{ $orangTua?->nama_lengkap }}" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                </div>
            </div>

            {{-- Status GPS --}}
            <div class="rounded-xl px-3.5 py-2.5 text-xs flex items-center justify-between"
                :class="gpsReady ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200'">
                <span x-text="gpsStatus"></span>
                <button type="button" @click="ambilLokasi()" class="font-bold underline ml-2">Refresh GPS</button>
            </div>

            {{-- Area Kamera --}}
            <div class="relative rounded-2xl overflow-hidden bg-gray-900">
                <div id="qr-reader-ortu"></div>
                <div x-show="cameraActive" class="laser-line-ortu"></div>
            </div>

            <div class="text-xs text-gray-500 bg-pink-50/70 border border-pink-100 rounded-xl p-3">
                Arahkan kamera ke <strong>QR Code yang tertempel di pintu masuk Nibasa</strong>.
                Scan saat mengantar mencatat <strong>Absen Masuk</strong>, scan saat menjemput mencatat <strong>Absen Penjemputan</strong>.
            </div>
        </div>
    @endif

    <div class="text-center">
        <a href="{{ route('orang-tua.presensi') }}" class="text-xs font-bold text-pink-600 hover:underline">
            &larr; Kembali ke Riwayat Presensi Anak
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
setInterval(() => {
    const el = document.getElementById('live-time-ortu');
    if (el) el.textContent = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
}, 1000);

function ortuQrScanner() {
    return {
        anakId: '{{ $anakList->first()?->id }}',
        suhuTubuh: '',
        pengantarPenjemput: '',
        latitude: null,
        longitude: null,
        gpsReady: false,
        gpsStatus: 'Mendeteksi lokasi GPS...',
        cameraActive: false,
        sedangProses: false,
        scanner: null,

        initScanner() {
            this.ambilLokasi();
            this.$nextTick(() => this.startCamera());
        },

        ambilLokasi() {
            if (!navigator.geolocation) {
                this.gpsReady = false;
                this.gpsStatus = 'Browser tidak mendukung GPS.';
                return;
            }
            this.gpsStatus = 'Mendeteksi lokasi GPS...';
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    this.latitude = pos.coords.latitude;
                    this.longitude = pos.coords.longitude;
                    this.gpsReady = true;
                    this.gpsStatus = 'GPS aktif (akurasi ±' + Math.round(pos.coords.accuracy) + 'm)';
                },
                () => {
                    this.gpsReady = false;
                    this.gpsStatus = 'Izin GPS ditolak. Aktifkan lokasi browser Anda.';
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        },

        startCamera() {
            if (!document.getElementById('qr-reader-ortu')) return;
            this.scanner = new Html5Qrcode('qr-reader-ortu');
            this.scanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 230, height: 230 } },
                (decodedText) => this.kirimScan(decodedText),
                () => {}
            ).then(() => {
                this.cameraActive = true;
            }).catch(() => {
                this.cameraActive = false;
                Swal.fire({
                    icon: 'error',
                    title: 'Kamera Tidak Dapat Diakses',
                    text: 'Pastikan izin kamera diberikan dan halaman diakses melalui HTTPS/localhost.',
                    confirmButtonColor: '#ec4899',
                });
            });
        },

        async kirimScan(qrToken) {
            if (this.sedangProses) return;
            this.sedangProses = true;

            try {
                const res = await fetch('{{ route("orang-tua.presensi.proses-scan") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        anak_id: this.anakId,
                        qr_token: qrToken,
                        latitude: this.latitude,
                        longitude: this.longitude,
                        suhu_tubuh: this.suhuTubuh || null,
                        pengantar_penjemput: this.pengantarPenjemput || null,
                    }),
                });
                const data = await res.json();
                Swal.fire({
                    icon: data.success ? 'success' : 'warning',
                    title: data.success ? (data.mode === 'jemput' ? 'Penjemputan Terdeteksi' : 'Absen Masuk Tercatat') : 'Perhatian',
                    text: data.message,
                    confirmButtonColor: '#ec4899',
                }).then(() => {
                    if (data.success) window.location.href = '{{ route("orang-tua.presensi") }}';
                });
            } catch (e) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan saat memproses QR Code.', confirmButtonColor: '#ec4899' });
            } finally {
                setTimeout(() => { this.sedangProses = false; }, 2000);
            }
        }
    };
}
</script>
@endpush

