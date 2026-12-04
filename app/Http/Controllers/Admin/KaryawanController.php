<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $query = Karyawan::with('user')
            ->when($request->search, fn ($q) => $q->where('nama_lengkap', 'like', "%{$request->search}%")
                ->orWhere('nik', 'like', "%{$request->search}%"))
            ->when($request->jabatan, fn ($q) => $q->where('jabatan', $request->jabatan))
            ->when($request->status, fn ($q) => $q->where('status', $request->status));

        $karyawan = $query->latest()->paginate(15)->withQueryString();

        return view('admin.karyawan.index', compact('karyawan'));
    }

    public function create()
    {
        return view('admin.karyawan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => ['required', 'string', 'max:50', 'unique:tb_karyawan,nik'],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'in:admin,pimpinan,guru,karyawan'],
            'divisi' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'tanggal_bergabung' => ['nullable', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:tb_user,email'],
            'password' => ['required', 'string', Password::min(8)],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name' => $validated['nama_lengkap'],
                'email' => Str::lower(trim($validated['email'])),
                'password' => Hash::make($validated['password']),
                'role' => $validated['jabatan'],
            ]);

            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('karyawan-foto', 'public');
            }

            Karyawan::create([
                'user_id' => $user->id,
                'nik' => trim($validated['nik']),
                'nama_lengkap' => $validated['nama_lengkap'],
                'jabatan' => $validated['jabatan'],
                'divisi' => $validated['divisi'] ?? null,
                'no_hp' => $validated['no_hp'] ?? null,
                'foto' => $fotoPath,
                'tanggal_bergabung' => $validated['tanggal_bergabung'] ?? null,
            ]);
        });

        return redirect()->route('admin.karyawan.index')
            ->with('success', 'Karyawan berhasil ditambahkan!');
    }

    public function show(Karyawan $karyawan)
    {
        $karyawan->load(['absensi' => fn ($q) => $q->latest()->take(10), 'izin' => fn ($q) => $q->latest()->take(5)]);

        return view('admin.karyawan.show', compact('karyawan'));
    }

    public function edit(Karyawan $karyawan)
    {
        return view('admin.karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $validated = $request->validate([
            'nik' => ['required', 'string', 'max:50', Rule::unique('tb_karyawan', 'nik')->ignore($karyawan->id)],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'in:admin,pimpinan,guru,karyawan'],
            'divisi' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'tanggal_bergabung' => ['nullable', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        // Keamanan: Pengguna tidak boleh menonaktifkan atau mengubah role akun sendiri
        if ($karyawan->user_id === auth()->id()) {
            if ($validated['status'] === 'nonaktif') {
                return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
            }
            if ($validated['jabatan'] !== auth()->user()->role) {
                return back()->with('error', 'Anda tidak dapat mengubah hak akses (role) akun Anda sendiri.');
            }
        }

        if ($request->hasFile('foto')) {
            if ($karyawan->foto && Storage::disk('public')->exists($karyawan->foto)) {
                Storage::disk('public')->delete($karyawan->foto);
            }
            $karyawan->foto = $request->file('foto')->store('karyawan-foto', 'public');
        }

        $karyawan->update([
            'nik' => trim($validated['nik']),
            'nama_lengkap' => $validated['nama_lengkap'],
            'jabatan' => $validated['jabatan'],
            'divisi' => $validated['divisi'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
            'tanggal_bergabung' => $validated['tanggal_bergabung'] ?? null,
            'status' => $validated['status'],
        ]);

        $karyawan->user->update([
            'name' => $validated['nama_lengkap'],
            'role' => $validated['jabatan'],
        ]);

        return redirect()->route('admin.karyawan.index')
            ->with('success', 'Data karyawan berhasil diperbarui!');
    }

    public function destroy(Karyawan $karyawan)
    {
        // Keamanan: Admin tidak boleh menghapus akun sendiri
        if ($karyawan->user_id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $karyawan->user->delete(); // cascade delete karyawan juga

        return redirect()->route('admin.karyawan.index')
            ->with('success', 'Karyawan berhasil dihapus.');
    }

    /**
     * Regenerate QR Token untuk karyawan
     */
    public function regenerateQr(Karyawan $karyawan)
    {
        $karyawan->regenerateQrToken();

        return back()->with('success', 'QR Code berhasil diperbarui!');
    }

    /**
     * Tampilkan kartu QR untuk diprint
     */
    public function kartuQr(Karyawan $karyawan)
    {
        return view('admin.karyawan.kartu-qr', compact('karyawan'));
    }
}
