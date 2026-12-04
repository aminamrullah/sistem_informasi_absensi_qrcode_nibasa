<?php

use App\Http\Controllers\Api\V1\AuthApiController;
use App\Http\Controllers\Api\V1\DaycareApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::post('/login', [AuthApiController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login');

    Route::middleware('api.auth')->group(function () {
        Route::get('/me', [AuthApiController::class, 'me'])->name('me');
        Route::post('/logout', [AuthApiController::class, 'logout'])->name('logout');

        Route::get('/anak', [DaycareApiController::class, 'listAnak'])->name('anak.index');
        Route::get('/anak/{anak}', [DaycareApiController::class, 'detailAnak'])->name('anak.show');

        Route::get('/presensi-anak', [DaycareApiController::class, 'listPresensiAnak'])->name('presensi-anak.index');
        Route::post('/presensi-anak', [DaycareApiController::class, 'storePresensiAnak'])->name('presensi-anak.store');

        Route::get('/aktivitas-anak', [DaycareApiController::class, 'listAktivitasAnak'])->name('aktivitas-anak.index');
        Route::post('/aktivitas-anak', [DaycareApiController::class, 'storeAktivitasAnak'])->name('aktivitas-anak.store');

        Route::get('/tumbuh-kembang', [DaycareApiController::class, 'listTumbuhKembang'])->name('tumbuh-kembang.index');
        Route::post('/tumbuh-kembang', [DaycareApiController::class, 'storeTumbuhKembang'])->name('tumbuh-kembang.store');

        Route::get('/tagihan', [DaycareApiController::class, 'listTagihan'])->name('tagihan.index');

        Route::get('/dataset/operasional-anak', [DaycareApiController::class, 'datasetOperasionalAnak'])->name('dataset.operasional');
    });
});
