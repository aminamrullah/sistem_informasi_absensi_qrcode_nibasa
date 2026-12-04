@extends('layouts.app')
@section('title', 'Tambah Anak Didik Baru')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
    <h2 class="text-lg font-bold text-gray-800 mb-6">Tambah Data Anak Didik</h2>
    <form method="POST" action="{{ route('admin.anak.store') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Pilih Orang Tua Terdaftar (Kosongkan jika buat akun Orang Tua baru)</label>
                <select name="orang_tua_id" class="select2-search w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm" data-placeholder="Cari nama orang tua...">
                    <option value="">-- Buat Akun Orang Tua Baru --</option>
                    @foreach($orangTuaList as $ortu)
                        <option value="{{ $ortu->id }}">{{ $ortu->nama_lengkap }} ({{ $ortu->no_hp }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Orang Tua (Jika baru)</label>
                <input type="text" name="nama_orang_tua" value="{{ old('nama_orang_tua') }}" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Email Orang Tua (Jika baru)</label>
                <input type="email" name="email_orang_tua" value="{{ old('email_orang_tua') }}" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">No HP Orang Tua (Jika baru)</label>
                <input type="text" name="no_hp_orang_tua" value="{{ old('no_hp_orang_tua') }}" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Orang Tua (Jika baru)</label>
                <input type="text" name="alamat_orang_tua" value="{{ old('alamat_orang_tua') }}" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
            </div>

            <div class="sm:col-span-2 pt-3 border-t border-gray-100">
                <h3 class="text-sm font-bold text-gray-800">Biodata Anak</h3>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap Anak *</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Panggilan</label>
                <input type="text" name="nama_panggilan" value="{{ old('nama_panggilan') }}" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Jenis Kelamin *</label>
                <select name="jenis_kelamin" required class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Tanggal Lahir *</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Paket Layanan *</label>
                <select name="paket_layanan" required class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
                    <option value="fullday">Fullday</option>
                    <option value="reguler">Reguler</option>
                    <option value="halfday">Halfday</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Pengasuh Penanggung Jawab</label>
                <select name="pengasuh_id" class="select2-search w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm" data-placeholder="Cari pengasuh...">
                    <option value="">-- Pilih Pengasuh --</option>
                    @foreach($pengasuhList as $p)
                        <option value="{{ $p->id }}">{{ $p->nama_lengkap }} ({{ $p->divisi }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Kecamatan Domisili *</label>
                <input type="text" name="domisili_kecamatan" value="{{ old('domisili_kecamatan') }}" required class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Foto Anak</label>
                <input type="file" name="foto" accept="image/*" class="w-full text-xs text-gray-500">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Alergi / Catatan Medis</label>
                <textarea name="alergi_catatan_medis" rows="2" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">{{ old('alergi_catatan_medis') }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="flex items-center gap-2 text-xs text-gray-700">
                    <input type="checkbox" name="consent_foto_web" value="1" class="rounded text-pink-600">
                    Orang Tua menyetujui publikasi foto kegiatan anak di web (UU PDP).
                </label>
            </div>
        </div>
        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('admin.anak.index') }}" class="px-4 py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-600">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-pink-600 text-white text-sm font-bold">Simpan Data Anak</button>
        </div>
    </form>
</div>
@endsection

