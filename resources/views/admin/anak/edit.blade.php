@extends('layouts.app')
@section('title', 'Edit Data Anak')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
    <h2 class="text-lg font-bold text-gray-800 mb-6">Edit Data Anak: {{ $anak->nama_lengkap }}</h2>
    <form method="POST" action="{{ route('admin.anak.update', $anak) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap *</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $anak->nama_lengkap) }}" required class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Panggilan</label>
                <input type="text" name="nama_panggilan" value="{{ old('nama_panggilan', $anak->nama_panggilan) }}" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Jenis Kelamin *</label>
                <select name="jenis_kelamin" required class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
                    <option value="L" @selected($anak->jenis_kelamin === 'L')>Laki-laki</option>
                    <option value="P" @selected($anak->jenis_kelamin === 'P')>Perempuan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Tanggal Lahir *</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $anak->tanggal_lahir->format('Y-m-d')) }}" required class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Paket Layanan *</label>
                <select name="paket_layanan" required class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
                    <option value="fullday" @selected($anak->paket_layanan === 'fullday')>Fullday</option>
                    <option value="reguler" @selected($anak->paket_layanan === 'reguler')>Reguler</option>
                    <option value="halfday" @selected($anak->paket_layanan === 'halfday')>Halfday</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Pengasuh</label>
                <select name="pengasuh_id" class="select2-search w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm" data-placeholder="Cari pengasuh...">
                    <option value="">-- Pilih Pengasuh --</option>
                    @foreach($pengasuhList as $p)
                        <option value="{{ $p->id }}" @selected($anak->pengasuh_id === $p->id)>{{ $p->nama_lengkap }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Kecamatan Domisili *</label>
                <input type="text" name="domisili_kecamatan" value="{{ old('domisili_kecamatan', $anak->domisili_kecamatan) }}" required class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Status *</label>
                <select name="status" required class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
                    <option value="aktif" @selected($anak->status === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected($anak->status === 'nonaktif')>Nonaktif</option>
                    <option value="lulus" @selected($anak->status === 'lulus')>Lulus</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Alergi / Catatan Medis</label>
                <textarea name="alergi_catatan_medis" rows="2" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">{{ old('alergi_catatan_medis', $anak->alergi_catatan_medis) }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="flex items-center gap-2 text-xs text-gray-700">
                    <input type="checkbox" name="consent_foto_web" value="1" @checked($anak->consent_foto_web) class="rounded text-pink-600">
                    Izin publikasi foto kegiatan anak di web (UU PDP)
                </label>
            </div>
        </div>
        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('admin.anak.show', $anak) }}" class="px-4 py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-600">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-pink-600 text-white text-sm font-bold">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection

