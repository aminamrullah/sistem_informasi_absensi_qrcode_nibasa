<?php

use App\Http\Controllers\Admin\AbsensiController as AdminAbsensiController;
use App\Http\Controllers\Admin\AnakController as AdminAnakController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\IzinController as AdminIzinController;
use App\Http\Controllers\Admin\KaryawanController;
use App\Http\Controllers\Admin\KinerjaController as AdminKinerjaController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LemburController as AdminLemburController;
use App\Http\Controllers\Admin\LokasiKantorController as AdminLokasiKantorController;
use App\Http\Controllers\Admin\PendaftaranController as AdminPendaftaranController;
use App\Http\Controllers\Admin\ShiftController;
use App\Http\Controllers\Admin\TagihanController as AdminTagihanController;
use App\Http\Controllers\Admin\UserPasswordController;
use App\Http\Controllers\Daycare\OperasionalAnakController;
use App\Http\Controllers\Karyawan\AbsensiController as KaryawanAbsensiController;
use App\Http\Controllers\Karyawan\DashboardController as KaryawanDashboardController;
use App\Http\Controllers\Karyawan\GantiPasswordController;
use App\Http\Controllers\Karyawan\IzinController as KaryawanIzinController;
use App\Http\Controllers\Karyawan\LemburController as KaryawanLemburController;
use App\Http\Controllers\Karyawan\ProfilController as KaryawanProfilController;
use App\Http\Controllers\OrangTua\PortalController as OrangTuaPortalController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PrivateFileController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Publik Daycare, Pendaftaran Online & Kepatuhan UU PDP
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/kebijakan-privasi', [PublicController::class, 'privacyPolicy'])->name('privacy.policy');
Route::get('/syarat-ketentuan', [PublicController::class, 'terms'])->name('terms');
Route::get('/pendaftaran', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
Route::post('/pendaftaran', [PendaftaranController::class, 'store'])
    ->middleware('throttle:15,1')
    ->name('pendaftaran.store');
Route::get('/pendaftaran/cek', [PendaftaranController::class, 'cekStatus'])->name('pendaftaran.cek');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,pimpinan'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Karyawan CRUD
    Route::resource('karyawan', KaryawanController::class);
    Route::post('karyawan/{karyawan}/regenerate-qr', [KaryawanController::class, 'regenerateQr'])->name('karyawan.regenerate-qr');
    Route::get('karyawan/{karyawan}/kartu-qr', [KaryawanController::class, 'kartuQr'])->name('karyawan.kartu-qr');

    // Shift
    Route::resource('shift', ShiftController::class);

    // Reset Password Karyawan (oleh Admin)
    Route::put('karyawan/{user}/reset-password', [UserPasswordController::class, 'update'])->name('karyawan.reset-password');

    // Lokasi Meja TU Nibasa (Standee QR & Koordinat GPS)
    Route::get('lokasi', [AdminLokasiKantorController::class, 'index'])->name('lokasi.index');
    Route::put('lokasi/{lokasi}', [AdminLokasiKantorController::class, 'update'])->name('lokasi.update');
    Route::post('lokasi/{lokasi}/regenerate-qr', [AdminLokasiKantorController::class, 'regenerateQr'])->name('lokasi.regenerate-qr');
    Route::get('lokasi/{lokasi}/cetak-standee', [AdminLokasiKantorController::class, 'cetakStandee'])->name('lokasi.cetak-standee');

    // Kelola Absensi
    Route::get('absensi', [AdminAbsensiController::class, 'index'])->name('absensi.index');
    Route::get('absensi-mandiri', [KaryawanAbsensiController::class, 'index'])->name('absensi.scan-mandiri');
    Route::get('absensi/{absensi}/edit', [AdminAbsensiController::class, 'edit'])->name('absensi.edit');
    Route::put('absensi/{absensi}', [AdminAbsensiController::class, 'update'])->name('absensi.update');

    // Kelola Izin
    Route::get('izin', [AdminIzinController::class, 'index'])->name('izin.index');
    Route::post('izin/{izin}/approve', [AdminIzinController::class, 'approve'])->name('izin.approve');
    Route::post('izin/{izin}/reject', [AdminIzinController::class, 'reject'])->name('izin.reject');

    // Kelola Lembur
    Route::get('lembur', [AdminLemburController::class, 'index'])->name('lembur.index');
    Route::post('lembur/{lembur}/approve', [AdminLemburController::class, 'approve'])->name('lembur.approve');
    Route::post('lembur/{lembur}/reject', [AdminLemburController::class, 'reject'])->name('lembur.reject');

    // Laporan Kinerja & Leaderboard (Karyawan Terbaik / Terburuk)
    Route::get('kinerja', [AdminKinerjaController::class, 'index'])->name('kinerja.index');
    Route::post('kinerja/kalkulasi', [AdminKinerjaController::class, 'kalkulasi'])->name('kinerja.kalkulasi');
    Route::get('kinerja/export-pdf', [AdminKinerjaController::class, 'exportPdf'])->name('kinerja.pdf');

    // Laporan Presensi Umum
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');

    // Manajemen Pendaftaran, Data Anak & Billing Daycare
    Route::get('pendaftaran', [AdminPendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::post('pendaftaran/{pendaftaran}/approve', [AdminPendaftaranController::class, 'approve'])->name('pendaftaran.approve');
    Route::post('pendaftaran/{pendaftaran}/reject', [AdminPendaftaranController::class, 'reject'])->name('pendaftaran.reject');

    Route::resource('anak', AdminAnakController::class);
    Route::get('anak/{anak}/export-pdf', [AdminAnakController::class, 'exportPdf'])->name('anak.pdf');
    Route::get('anak/{anak}/kartu-qr', [AdminAnakController::class, 'kartuQr'])->name('anak.kartu-qr');
    Route::post('anak/{anak}/regenerate-qr', [AdminAnakController::class, 'regenerateQr'])->name('anak.regenerate-qr');

    Route::get('tagihan', [AdminTagihanController::class, 'index'])->name('tagihan.index');
    Route::post('tagihan/generate', [AdminTagihanController::class, 'generate'])->name('tagihan.generate');
    Route::post('tagihan/{tagihan}/verifikasi', [AdminTagihanController::class, 'verifikasi'])->name('tagihan.verifikasi');
    Route::post('tagihan/{tagihan}/pengingat', [AdminTagihanController::class, 'kirimPengingat'])->name('tagihan.pengingat');
    Route::get('tagihan/export-pdf', [AdminTagihanController::class, 'exportPdf'])->name('tagihan.pdf');
    Route::get('notifikasi', [AdminTagihanController::class, 'notifikasiIndex'])->name('notifikasi.index');
});

/*
|--------------------------------------------------------------------------
| Operasional Pengasuhan Anak (Admin, Pimpinan, Guru & Karyawan)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,pimpinan,guru,karyawan'])->prefix('daycare')->name('daycare.')->group(function () {
    Route::get('/presensi-anak', [OperasionalAnakController::class, 'presensiIndex'])->name('presensi-anak.index');
    Route::post('/presensi-anak', [OperasionalAnakController::class, 'presensiStore'])->name('presensi-anak.store');
    Route::post('/presensi-anak/scan-qr', [OperasionalAnakController::class, 'scanQr'])
        ->middleware('throttle:60,1')
        ->name('presensi-anak.scan-qr');
    Route::post('/presensi-anak/{anak}/pengingat-jemput', [OperasionalAnakController::class, 'kirimPengingatJemput'])->name('presensi-anak.pengingat');

    Route::get('/aktivitas-anak', [OperasionalAnakController::class, 'aktivitasIndex'])->name('aktivitas-anak.index');
    Route::post('/aktivitas-anak', [OperasionalAnakController::class, 'aktivitasStore'])->name('aktivitas-anak.store');

    Route::get('/tumbuh-kembang', [OperasionalAnakController::class, 'tumbuhKembangIndex'])->name('tumbuh-kembang.index');
    Route::post('/tumbuh-kembang', [OperasionalAnakController::class, 'tumbuhKembangStore'])->name('tumbuh-kembang.store');
});

/*
|--------------------------------------------------------------------------
| Portal Orang Tua (Role: orang_tua)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:orang_tua'])->prefix('orang-tua')->name('orang-tua.')->group(function () {
    Route::get('/dashboard', [OrangTuaPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/aktivitas', [OrangTuaPortalController::class, 'aktivitas'])->name('aktivitas');
    Route::get('/tumbuh-kembang', [OrangTuaPortalController::class, 'tumbuhKembang'])->name('tumbuh-kembang');
    Route::get('/anak/{anak}/export-pdf', [OrangTuaPortalController::class, 'downloadLaporanAnakPdf'])->name('anak.pdf');
    Route::get('/presensi', [OrangTuaPortalController::class, 'presensi'])->name('presensi');
    Route::get('/presensi/scan', [OrangTuaPortalController::class, 'scanPresensi'])->name('presensi.scan');
    Route::post('/presensi/scan', [OrangTuaPortalController::class, 'prosesScanPresensi'])
        ->middleware('throttle:30,1')
        ->name('presensi.proses-scan');
    Route::get('/tagihan', [OrangTuaPortalController::class, 'tagihan'])->name('tagihan');
    Route::post('/tagihan/{tagihan}/bayar', [OrangTuaPortalController::class, 'uploadBukti'])->name('tagihan.bayar');
    Route::get('/tagihan/{tagihan}/invoice-pdf', [OrangTuaPortalController::class, 'downloadInvoicePdf'])->name('tagihan.pdf');
    Route::get('/profil', [OrangTuaPortalController::class, 'profil'])->name('profil');
    Route::put('/profil', [OrangTuaPortalController::class, 'updateProfil'])->name('profil.update');
    Route::put('/anak/{anak}/consent', [OrangTuaPortalController::class, 'updateConsent'])->name('anak.consent');
    Route::get('/anak/{anak}/kartu-qr', [OrangTuaPortalController::class, 'kartuQr'])->name('anak.kartu-qr');
});

/*
|--------------------------------------------------------------------------
| Private File Storage (Bukti Pembayaran & Berkas Terotorisasi)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/files/tagihan/{tagihan}/bukti', [PrivateFileController::class, 'buktiTagihan'])->name('files.tagihan.bukti');
    Route::get('/files/izin/{izin}/lampiran', [PrivateFileController::class, 'lampiranIzin'])->name('files.izin.lampiran');
});

/*
|--------------------------------------------------------------------------
| Presensi Mandiri Scan QR Meja TU (Dapat diakses oleh Semua: Guru, Karyawan, Admin, Pimpinan)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:karyawan,guru,admin,pimpinan'])->prefix('karyawan')->name('karyawan.')->group(function () {
    Route::get('/absensi', [KaryawanAbsensiController::class, 'index'])->name('absensi.index');
    Route::post('/absensi/proses', [KaryawanAbsensiController::class, 'prosesScan'])
        ->middleware('throttle:30,1')
        ->name('absensi.proses');
});

/*
|--------------------------------------------------------------------------
| Area Khusus Guru & Karyawan
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:karyawan,guru'])->prefix('karyawan')->name('karyawan.')->group(function () {
    Route::get('/dashboard', [KaryawanDashboardController::class, 'index'])->name('dashboard');
    Route::get('/riwayat', [KaryawanDashboardController::class, 'riwayat'])->name('riwayat');

    // Profil Karyawan & Ganti Password
    Route::get('/profil', [KaryawanProfilController::class, 'edit'])->name('profil');
    Route::put('/profil', [KaryawanProfilController::class, 'updateProfil'])->name('profil.update');
    Route::put('/profil/password', [KaryawanProfilController::class, 'updatePassword'])->name('profil.password');

    // Alias rute lama agar kompatibel
    Route::get('/ganti-password', [KaryawanProfilController::class, 'edit'])->name('ganti-password');
    Route::put('/ganti-password', [GantiPasswordController::class, 'update'])->name('ganti-password.update');

    // Lembur & Izin
    Route::resource('lembur', KaryawanLemburController::class)->only(['index', 'create', 'store']);
    Route::resource('izin', KaryawanIzinController::class)->only(['index', 'create', 'store', 'show']);
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
