@extends('layouts.app')
@section('title', 'Kelola Lokasi & QR Standee')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Pengaturan QR Code & Geofencing</h2>
        <p class="text-sm text-gray-500 mt-0.5">Kelola stiker QR Code beserta radius koordinat GPS validasi.</p>
    </div>

    @foreach($lokasiList as $lokasi)
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6">
            <div class="flex flex-col lg:flex-row items-start gap-6">
                {{-- Preview Standee QR Mini --}}
                <div class="flex-shrink-0 w-full sm:w-60 bg-gradient-to-b from-pink-50 to-white p-4 rounded-2xl border border-pink-100 text-center">
                    <div class="text-xs font-bold text-pink-600 uppercase tracking-wider mb-2">Pratinjau Standee QR</div>
                    <div class="bg-white p-3 rounded-xl shadow-inner inline-block mx-auto mb-3">
                        {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(160)->margin(1)->generate($lokasi->qr_token) !!}
                    </div>
                    <div class="text-[11px] font-mono text-gray-600 bg-white px-2 py-1 rounded-md border border-gray-200 truncate mb-3" title="{{ $lokasi->qr_token }}">
                        {{ $lokasi->qr_token }}
                    </div>
                    <div class="space-y-2">
                        <a href="{{ route('admin.lokasi.cetak-standee', $lokasi) }}" target="_blank"
                            class="inline-flex items-center justify-center gap-1.5 w-full bg-gradient-to-r from-pink-500 to-pink-600 text-white text-xs font-bold py-2 rounded-xl shadow-sm hover:from-pink-600 hover:to-pink-700 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            Cetak Standee QR Code
                        </a>
                        <form action="{{ route('admin.lokasi.regenerate-qr', $lokasi) }}" method="POST"
                            onsubmit="return confirm('Peringatan: Membuat QR baru akan membatalkan QR stiker lama yang sedang ditempel. Yakin?')">
                            @csrf
                            <button type="submit"
                                class="inline-flex items-center justify-center gap-1.5 w-full bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold py-1.5 rounded-xl transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                Regenerate Token QR
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Form Konfigurasi Koordinat & Geofencing --}}
                <div class="flex-1 w-full">
                    <form action="{{ route('admin.lokasi.update', $lokasi) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nama Titik Presensi</label>
                                <input type="text" name="nama_lokasi" value="{{ old('nama_lokasi', $lokasi->nama_lokasi) }}" required
                                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-pink-500 focus:ring-pink-500 text-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Latitude GPS</label>
                                <input type="text" id="lat-input" name="latitude" value="{{ old('latitude', $lokasi->latitude) }}" required
                                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-pink-500 focus:ring-pink-500 text-sm font-mono">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Longitude GPS</label>
                                <input type="text" id="long-input" name="longitude" value="{{ old('longitude', $lokasi->longitude) }}" required
                                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-pink-500 focus:ring-pink-500 text-sm font-mono">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Radius Toleransi (Meter)</label>
                                <input type="number" name="radius_meter" min="5" max="500" value="{{ old('radius_meter', $lokasi->radius_meter) }}" required
                                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-pink-500 focus:ring-pink-500 text-sm">
                                <p class="text-[11px] text-gray-500 mt-1">Disarankan 20 - 30 meter untuk mengantisipasi deviasi GPS ruangan tertutup.</p>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Status Titik Lokasi</label>
                                <select name="is_active" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-pink-500 focus:ring-pink-500 text-sm">
                                    <option value="1" {{ $lokasi->is_active ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ !$lokasi->is_active ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        {{-- Tombol Ambil Koordinat Sekarang --}}
                        <div class="p-3 bg-gray-50 rounded-xl border border-gray-200 mb-4 flex items-center justify-between">
                            <span class="text-xs text-gray-600">Sedang berada di Nibasa sekarang?</span>
                            <button type="button" onclick="ambilLokasiSaatIni()"
                                class="inline-flex items-center gap-1.5 text-xs font-bold text-pink-600 hover:text-pink-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                Isi Otomatis Koordinat Saya
                            </button>
                        </div>

                        <div class="flex items-center justify-end">
                            <button type="submit"
                                class="bg-gradient-to-r from-pink-500 to-pink-600 text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-md shadow-pink-500/25 hover:from-pink-600 hover:to-pink-700 transition">
                                Simpan Perubahan Titik Nibasa
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>

<script>
function ambilLokasiSaatIni() {
    if (!navigator.geolocation) {
        alert('Geolocation tidak didukung oleh browser Anda.');
        return;
    }
    navigator.geolocation.getCurrentPosition(
        (pos) => {
            document.getElementById('lat-input').value = pos.coords.latitude.toFixed(8);
            document.getElementById('long-input').value = pos.coords.longitude.toFixed(8);
            alert('Koordinat berhasil diisi dari GPS perangkat Anda!');
        },
        (err) => {
            alert('Gagal mengambil koordinat: ' + err.message);
        },
        { enableHighAccuracy: true }
    );
}
</script>
@endsection

