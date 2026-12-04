<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use App\Models\LokasiKantor;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Shift Default ---
        $shiftPagi = Shift::firstOrCreate(
            ['nama_shift' => 'Pagi'],
            [
                'jam_masuk' => '07:00:00',
                'jam_keluar' => '15:00:00',
                'toleransi_terlambat_menit' => 15,
                'is_active' => true,
            ]
        );

        Shift::firstOrCreate(
            ['nama_shift' => 'Siang'],
            [
                'jam_masuk' => '12:00:00',
                'jam_keluar' => '20:00:00',
                'toleransi_terlambat_menit' => 15,
                'is_active' => true,
            ]
        );

        // --- Lokasi Meja TU Nibasa ---
        LokasiKantor::firstOrCreate(
            ['nama_lokasi' => 'Meja TU Nibasa'],
            [
                'qr_token' => 'TU-NIBASA-MEJA-UTAMA-2026',
                'latitude' => -6.20880000,
                'longitude' => 106.84560000,
                'radius_meter' => 25,
                'is_active' => true,
            ]
        );

        // --- Admin ---
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@nibasa.id'],
            [
                'name' => 'Admin Nibasa',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        Karyawan::firstOrCreate(
            ['nik' => 'ADM001'],
            [
                'user_id' => $adminUser->id,
                'nama_lengkap' => 'Admin Nibasa',
                'jabatan' => 'admin',
                'divisi' => 'Manajemen',
                'no_hp' => '089798887850',
                'tanggal_bergabung' => '2024-01-01',
                'kuota_cuti_tahunan' => 12,
                'status' => 'aktif',
            ]
        );

        // --- Pimpinan / Kepala Sekolah ---
        $pimpinan = User::firstOrCreate(
            ['email' => 'pimpinan@nibasa.id'],
            [
                'name' => 'Dr. Hj. Nurul Hidayah, M.Pd',
                'password' => Hash::make('password123'),
                'role' => 'pimpinan',
            ]
        );

        Karyawan::firstOrCreate(
            ['nik' => 'KS001'],
            [
                'user_id' => $pimpinan->id,
                'nama_lengkap' => 'Dr. Hj. Nurul Hidayah, M.Pd',
                'jabatan' => 'pimpinan',
                'divisi' => 'Pimpinan & Yayasan',
                'no_hp' => '081122334455',
                'tanggal_bergabung' => '2023-01-01',
                'kuota_cuti_tahunan' => 12,
                'status' => 'aktif',
            ]
        );

        // --- Guru 1 ---
        $guru1 = User::firstOrCreate(
            ['email' => 'siti@nibasa.id'],
            [
                'name' => 'Siti Rahmawati',
                'password' => Hash::make('password123'),
                'role' => 'guru',
            ]
        );

        Karyawan::firstOrCreate(
            ['nik' => 'GR001'],
            [
                'user_id' => $guru1->id,
                'nama_lengkap' => 'Siti Rahmawati',
                'jabatan' => 'guru',
                'divisi' => 'Kelas Bayi',
                'no_hp' => '081234567890',
                'tanggal_bergabung' => '2024-02-01',
                'kuota_cuti_tahunan' => 12,
                'status' => 'aktif',
            ]
        );

        // --- Guru 2 ---
        $guru2 = User::firstOrCreate(
            ['email' => 'fatimah@nibasa.id'],
            [
                'name' => 'Fatimah Azzahra',
                'password' => Hash::make('password123'),
                'role' => 'guru',
            ]
        );

        Karyawan::firstOrCreate(
            ['nik' => 'GR002'],
            [
                'user_id' => $guru2->id,
                'nama_lengkap' => 'Fatimah Azzahra',
                'jabatan' => 'guru',
                'divisi' => 'Kelas Balita',
                'no_hp' => '081298765432',
                'tanggal_bergabung' => '2024-03-01',
                'kuota_cuti_tahunan' => 12,
                'status' => 'aktif',
            ]
        );

        // --- Karyawan ---
        $kar1 = User::firstOrCreate(
            ['email' => 'budi@nibasa.id'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'role' => 'karyawan',
            ]
        );

        Karyawan::firstOrCreate(
            ['nik' => 'KR001'],
            [
                'user_id' => $kar1->id,
                'nama_lengkap' => 'Budi Santoso',
                'jabatan' => 'karyawan',
                'divisi' => 'Kebersihan & Logistik',
                'no_hp' => '085612345678',
                'tanggal_bergabung' => '2024-04-01',
                'kuota_cuti_tahunan' => 12,
                'status' => 'aktif',
            ]
        );

        $this->call(DaycareSeeder::class);
    }
}
