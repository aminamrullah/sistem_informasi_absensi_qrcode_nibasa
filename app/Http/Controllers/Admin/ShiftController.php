<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = Shift::latest()->get();

        return view('admin.shift.index', compact('shifts'));
    }

    public function create()
    {
        return view('admin.shift.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_shift' => 'required|string|max:50',
            'jam_masuk' => 'required|date_format:H:i',
            'jam_keluar' => 'required|date_format:H:i',
            'toleransi_terlambat_menit' => 'required|integer|min:0|max:120',
            'is_active' => 'nullable|boolean',
        ]);

        Shift::create([
            'nama_shift' => $validated['nama_shift'],
            'jam_masuk' => $validated['jam_masuk'],
            'jam_keluar' => $validated['jam_keluar'],
            'toleransi_terlambat_menit' => $validated['toleransi_terlambat_menit'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.shift.index')
            ->with('success', 'Shift berhasil ditambahkan!');
    }

    public function show(Shift $shift)
    {
        return view('admin.shift.show', compact('shift'));
    }

    public function edit(Shift $shift)
    {
        return view('admin.shift.edit', compact('shift'));
    }

    public function update(Request $request, Shift $shift)
    {
        $request->validate([
            'nama_shift' => 'required|string|max:50',
            'jam_masuk' => 'required|date_format:H:i',
            'jam_keluar' => 'required|date_format:H:i',
            'toleransi_terlambat_menit' => 'required|integer|min:0|max:120',
            'is_active' => 'boolean',
        ]);

        $shift->update([
            ...$request->only(['nama_shift', 'jam_masuk', 'jam_keluar', 'toleransi_terlambat_menit']),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.shift.index')
            ->with('success', 'Shift berhasil diperbarui!');
    }

    public function destroy(Shift $shift)
    {
        $shift->delete();

        return redirect()->route('admin.shift.index')
            ->with('success', 'Shift berhasil dihapus.');
    }
}
