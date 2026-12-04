<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    /**
     * Tampilkan halaman profil karyawan dan ganti password
     */
    public function edit()
    {
        $user = auth()->user();
        $karyawan = $user->karyawan;

        if (! $karyawan) {
            abort(404, 'Profil karyawan tidak ditemukan.');
        }

        return view('karyawan.profil', compact('user', 'karyawan'));
    }

    /**
     * Update data biodata karyawan (Nama, Email, No HP, Foto)
     */
    public function updateProfil(Request $request)
    {
        $user = auth()->user();
        $karyawan = $user->karyawan;

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', Rule::unique('tb_user', 'email')->ignore($user->id)],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email tersebut sudah digunakan akun lain.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Upload foto profil jika ada
        if ($request->hasFile('foto')) {
            if ($karyawan->foto && Storage::disk('public')->exists($karyawan->foto)) {
                Storage::disk('public')->delete($karyawan->foto);
            }
            $path = $request->file('foto')->store('karyawan-foto', 'public');
            $karyawan->foto = $path;
        }

        $karyawan->nama_lengkap = $validated['nama_lengkap'];
        $karyawan->no_hp = $validated['no_hp'] ?? null;
        $karyawan->save();

        $user->name = $validated['nama_lengkap'];
        $user->email = $validated['email'];
        $user->save();

        return redirect()->route('karyawan.profil')->with('success', 'Data profil Anda berhasil diperbarui.');
    }

    /**
     * Update kata sandi akun karyawan
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $user = auth()->user();

        if (! Hash::check($request->password_lama, $user->password)) {
            return back()
                ->withErrors(['password_lama' => 'Password lama yang Anda masukkan tidak sesuai.'])
                ->withInput();
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('karyawan.profil')->with('success', 'Password akun Anda berhasil diperbarui.');
    }
}
