@extends('layouts.app')
@section('title', 'Buku Penghubung Digital (Daily Activity Log)')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Buku Penghubung Digital</h2>
        <p class="text-sm text-gray-500">Catat aktivitas harian anak (makan, tidur, stimulasi, kesehatan) untuk dipantau Orang Tua.</p>
    </div>
    <form method="GET" class="flex gap-2">
        <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()" class="rounded-xl border border-gray-200 px-3 py-2 text-sm bg-white">
        <select name="anak_id" onchange="this.form.submit()" class="select2-search min-w-[200px] rounded-xl border border-gray-200 px-3 py-2 text-sm bg-white" data-placeholder="Cari siswa...">
            <option value="">Semua Anak</option>
            @foreach($anakList as $a)
                <option value="{{ $a->id }}" @selected((int)$anakId === $a->id)>{{ $a->nama_lengkap }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <h3 class="font-bold text-gray-800 mb-4">Tambah Catatan Aktivitas</h3>
        <form method="POST" action="{{ route('daycare.aktivitas-anak.store') }}" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Anak *</label>
                <select name="anak_id" required class="select2-search w-full rounded-xl border border-gray-200 px-3 py-2 text-sm" data-placeholder="Cari nama siswa...">
                    @foreach($anakList as $a)
                        <option value="{{ $a->id }}">{{ $a->nama_lengkap }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal *</label>
                    <input type="date" name="tanggal" value="{{ $tanggal }}" required class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Waktu *</label>
                    <input type="time" name="waktu" value="{{ now()->format('H:i') }}" required class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kategori *</label>
                    <select name="kategori" required class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        <option value="makan">Makan & Minum</option>
                        <option value="tidur">Tidur Siang</option>
                        <option value="kegiatan">Kegiatan Belajar</option>
                        <option value="kesehatan">Kesehatan</option>
                        <option value="toilet">Toilet Training</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Mood Anak *</label>
                    <select name="mood" required class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        <option value="ceria">Ceria</option>
                        <option value="aktif">Aktif</option>
                        <option value="tenang">Tenang</option>
                        <option value="mengantuk">Mengantuk</option>
                        <option value="rewel">Rewel</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Judul Aktivitas *</label>
                <input type="text" name="judul" placeholder="Contoh: Makan Siang Nasi Tim" required class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Deskripsi Lengkap *</label>
                <textarea name="deskripsi" rows="3" required class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Foto Kegiatan (Opsional)</label>
                <input type="file" name="foto" accept="image/*" class="w-full text-xs text-gray-500">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-pink-600 hover:bg-pink-700 text-white font-bold text-sm transition">
                Simpan ke Buku Penghubung
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 space-y-4">
        @forelse($aktivitasList as $akt)
            <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-pink-50 text-pink-700 uppercase">{{ $akt->kategori }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 capitalize">Mood: {{ $akt->mood }}</span>
                    </div>
                    <span class="text-xs font-mono text-gray-400">{{ $akt->tanggal->format('d M Y') }} • {{ $akt->waktu }}</span>
                </div>
                <h4 class="font-bold text-gray-900">{{ $akt->anak?->nama_lengkap }} — {{ $akt->judul }}</h4>
                <p class="text-sm text-gray-600 mt-1">{{ $akt->deskripsi }}</p>
                <div class="mt-2 text-xs text-gray-400">Dicatat oleh: {{ $akt->pengasuh?->nama_lengkap ?? 'Pengasuh' }}</div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-gray-200 p-10 text-center text-sm text-gray-400">
                Belum ada catatan aktivitas pada tanggal ini.
            </div>
        @endforelse
        {{ $aktivitasList->links() }}
    </div>
</div>
@endsection

