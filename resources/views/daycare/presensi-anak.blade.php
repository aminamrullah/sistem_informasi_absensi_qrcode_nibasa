@extends('layouts.app')
@section('title', 'Presensi Anak Harian')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Presensi Kedatangan & Penjemputan Anak</h2>
        <p class="text-sm text-gray-500">Catat jam datang/jemput, suhu tubuh, dan kirim notifikasi pengingat jemput ke Orang Tua.</p>
    </div>
    <form method="GET" class="flex items-center gap-2">
        <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()" class="rounded-xl border border-gray-200 px-3 py-2 text-sm bg-white">
    </form>
</div>

{{-- Scanner QR Anak (Drop-off & Pick-up) --}}
<div class="mb-6 bg-white rounded-2xl border border-pink-100 p-5 shadow-sm" x-data="qrAnakScanner()">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h3 class="font-bold text-gray-800">Scan QR Code Presensi Anak (Datang / Jemput)</h3>
            <p class="text-xs text-gray-500">Arahkan kamera ke Kartu QR Anak milik Orang Tua untuk mencatat jam datang atau jam jemput secara otomatis.</p>
        </div>
        <button type="button" @click="toggleScanner()"
            class="px-4 py-2 rounded-xl text-xs font-bold transition shadow-sm"
            :class="aktif ? 'bg-gray-100 text-gray-700 hover:bg-gray-200' : 'bg-pink-600 text-white hover:bg-pink-700'">
            <span x-text="aktif ? 'Tutup Kamera' : 'Buka Scanner QR Anak'"></span>
        </button>
    </div>

    <div x-show="aktif" x-cloak class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4 items-start">
        <div>
            <div id="qr-reader-anak" class="rounded-xl overflow-hidden border border-gray-200 bg-gray-50"></div>
        </div>
        <div class="space-y-3">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Suhu Tubuh Saat Datang (°C, opsional)</label>
                <input type="number" step="0.1" x-model="suhuTubuh" placeholder="36.5" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Pengantar / Penjemput (opsional)</label>
                <input type="text" x-model="pengantarPenjemput" placeholder="Kosongkan jika orang tua terdaftar" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
            </div>
            <div class="text-xs text-gray-500 bg-pink-50/60 border border-pink-100 rounded-xl p-3">
                Scan pertama hari ini mencatat <strong>Jam Datang</strong>, scan kedua mencatat <strong>Jam Jemput</strong>.
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <h3 class="font-bold text-gray-800 mb-4">Input / Update Presensi Anak</h3>
        <form method="POST" action="{{ route('daycare.presensi-anak.store') }}" class="space-y-3">
            @csrf
            <input type="hidden" name="tanggal" value="{{ $tanggal }}">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Pilih Anak *</label>
                <select name="anak_id" required class="select2-search w-full rounded-xl border border-gray-200 px-3 py-2 text-sm" data-placeholder="Cari nama siswa...">
                    @foreach($anakAktif as $anak)
                        <option value="{{ $anak->id }}">{{ $anak->nama_lengkap }} ({{ $anak->kode_anak }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Jam Datang</label>
                    <input type="time" name="jam_datang" value="{{ now()->format('H:i') }}" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Jam Jemput</label>
                    <input type="time" name="jam_jemput" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Status *</label>
                    <select name="status" required class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        <option value="hadir">Hadir</option>
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                        <option value="alpha">Alpha</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Suhu (°C)</label>
                    <input type="number" step="0.1" name="suhu_tubuh" placeholder="36.5" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Pengantar</label>
                    <input type="text" name="pengantar" placeholder="Ibu / Ayah" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Penjemput</label>
                    <input type="text" name="penjemput" placeholder="Nama penjemput" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Catatan</label>
                <input type="text" name="catatan" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-pink-600 hover:bg-pink-700 text-white font-bold text-sm transition">
                Simpan Presensi Anak
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 font-bold border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3">Anak</th>
                        <th class="px-4 py-3">Datang / Jemput</th>
                        <th class="px-4 py-3">Suhu & Status</th>
                        <th class="px-4 py-3 text-right">Pengingat WA/Email</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($anakAktif as $anak)
                        @php $p = $presensiMap->get($anak->id); @endphp
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-bold text-gray-800">{{ $anak->nama_lengkap }}</div>
                                <div class="text-xs text-gray-400">{{ $anak->orangTua?->nama_lengkap }} ({{ $anak->orangTua?->no_hp }})</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div>Datang: <strong>{{ $p?->jam_datang ?? '-' }}</strong> ({{ $p?->pengantar ?? '-' }})</div>
                                <div>Jemput: <strong>{{ $p?->jam_jemput ?? '-' }}</strong> ({{ $p?->penjemput ?? '-' }})</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <span class="px-2 py-0.5 rounded-full font-bold uppercase {{ $p ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $p?->status ?? 'Belum Tercatat' }}
                                </span>
                                @if($p?->suhu_tubuh)
                                    <span class="ml-1 font-mono text-gray-600">{{ $p->suhu_tubuh }}°C</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('daycare.presensi-anak.pengingat', $anak) }}">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-pink-50 hover:bg-pink-100 text-pink-700 text-xs font-bold transition">
                                        Kirim Pengingat Jemput
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
function qrAnakScanner() {
    return {
        aktif: false,
        scanner: null,
        sedangProses: false,
        suhuTubuh: '',
        pengantarPenjemput: '',

        toggleScanner() {
            this.aktif ? this.stopScanner() : this.startScanner();
        },

        startScanner() {
            this.aktif = true;
            this.$nextTick(() => {
                if (!this.scanner) {
                    this.scanner = new Html5Qrcode('qr-reader-anak');
                }
                this.scanner.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 220, height: 220 } },
                    (decodedText) => this.kirimScan(decodedText),
                    () => {}
                ).catch((err) => {
                    Swal.fire({ icon: 'error', title: 'Kamera Tidak Tersedia', text: 'Pastikan izin kamera aktif atau gunakan HTTPS.', confirmButtonColor: '#ec4899' });
                    this.aktif = false;
                });
            });
        },

        stopScanner() {
            if (this.scanner && this.aktif) {
                this.scanner.stop().catch(() => {});
            }
            this.aktif = false;
        },

        async kirimScan(qrToken) {
            if (this.sedangProses) return;
            this.sedangProses = true;

            try {
                const res = await fetch('{{ route("daycare.presensi-anak.scan-qr") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        qr_token: qrToken,
                        suhu_tubuh: this.suhuTubuh || null,
                        pengantar_penjemput: this.pengantarPenjemput || null,
                    }),
                });
                const data = await res.json();
                Swal.fire({
                    icon: data.success ? 'success' : 'info',
                    title: data.success ? 'Presensi Tercatat' : 'Informasi Presensi',
                    text: data.message,
                    confirmButtonColor: '#ec4899',
                }).then(() => {
                    if (data.success) window.location.reload();
                });
            } catch (e) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan saat memproses QR Code.', confirmButtonColor: '#ec4899' });
            } finally {
                setTimeout(() => { this.sedangProses = false; }, 1800);
            }
        }
    };
}
</script>
@endpush

