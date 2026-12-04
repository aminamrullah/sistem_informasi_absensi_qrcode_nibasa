<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LokasiKantor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LokasiKantorController extends Controller
{
    public function index()
    {
        $lokasiList = LokasiKantor::latest()->get();

        return view('admin.lokasi.index', compact('lokasiList'));
    }

    public function update(Request $request, LokasiKantor $lokasi)
    {
        $validated = $request->validate([
            'nama_lokasi' => ['required', 'string', 'max:100'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meter' => ['required', 'integer', 'min:5', 'max:500'],
            'is_active' => ['required', 'boolean'],
        ]);

        $lokasi->update($validated);

        return back()->with('success', "Titik lokasi {$lokasi->nama_lokasi} berhasil diperbarui.");
    }

    public function regenerateQr(LokasiKantor $lokasi)
    {
        $newToken = 'TU-NIBASA-'.strtoupper(Str::random(12));
        $lokasi->update(['qr_token' => $newToken]);

        return back()->with('success', 'QR Code Meja TU berhasil diperbarui. Silakan cetak ulang stiker/standee.');
    }

    public function cetakStandee(LokasiKantor $lokasi)
    {
        return view('admin.lokasi.cetak_standee', compact('lokasi'));
    }
}
