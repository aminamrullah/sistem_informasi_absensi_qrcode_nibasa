<?php

namespace App\Http\Controllers;

use App\Models\Izin;
use App\Models\Tagihan;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrivateFileController extends Controller
{
    /**
     * Sajikan bukti pembayaran tagihan dari private storage secara aman (otorisasi role/pemilik).
     */
    public function buktiTagihan(Tagihan $tagihan): StreamedResponse
    {
        $user = auth()->user();
        $isAdmin = $user->isAdmin() || $user->isPimpinan();
        $isOwner = $user->isOrangTua() && $user->orangTua && $tagihan->orang_tua_id === $user->orangTua->id;

        abort_if(! $isAdmin && ! $isOwner, 403, 'Anda tidak berhak mengakses berkas ini.');
        abort_if(! $tagihan->bukti_bayar || ! Storage::disk('local')->exists($tagihan->bukti_bayar), 404, 'Berkas tidak ditemukan.');

        return Storage::disk('local')->response($tagihan->bukti_bayar);
    }

    /**
     * Sajikan lampiran surat izin/sakit karyawan dari private storage.
     */
    public function lampiranIzin(Izin $izin): StreamedResponse
    {
        $user = auth()->user();
        $isAdmin = $user->isAdmin() || $user->isPimpinan();
        $isOwner = $user->karyawan && $izin->karyawan_id === $user->karyawan->id;

        abort_if(! $isAdmin && ! $isOwner, 403, 'Anda tidak berhak mengakses berkas ini.');
        abort_if(! $izin->file_lampiran, 404, 'Berkas tidak ditemukan.');

        if (Storage::disk('local')->exists($izin->file_lampiran)) {
            return Storage::disk('local')->response($izin->file_lampiran);
        }

        abort_if(! Storage::disk('public')->exists($izin->file_lampiran), 404, 'Berkas tidak ditemukan.');

        return Storage::disk('public')->response($izin->file_lampiran);
    }
}
