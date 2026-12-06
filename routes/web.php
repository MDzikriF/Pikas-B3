<?php
// ============================================================
// routes/web.php
// ============================================================

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DetectController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\EdukasiController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\AboutController;

Route::get('/',        [HomeController::class,     'index'])->name('home');
Route::get('/deteksi', [DetectController::class,   'index'])->name('detect');
Route::get('/lokasi',  [LocationController::class, 'index'])->name('lokasi');
Route::get('/edukasi', [EdukasiController::class,  'index'])->name('edukasi');

Route::prefix('riwayat')->name('history.')->group(function () {
    Route::get('/',               [HistoryController::class, 'index'])->name('index');
    Route::get('/export',         [HistoryController::class, 'export'])->name('export');
    Route::get('/{detection}',    [HistoryController::class, 'show'])->name('show');
    Route::delete('/{detection}', [HistoryController::class, 'destroy'])->name('destroy');
    Route::delete('/',            [HistoryController::class, 'clear'])->name('clear');
});

Route::prefix('tentang')->name('tentang.')->group(function () {
    Route::get('/tim',      [AboutController::class, 'tim'])->name('tim');
    Route::get('/kontak',   [AboutController::class, 'kontak'])->name('kontak');
    Route::post('/kontak',  [AboutController::class, 'sendKontak'])->name('kontak.send');
    Route::get('/privasi',  [AboutController::class, 'privasi'])->name('privasi');
    Route::get('/api-docs', [AboutController::class, 'apiDocs'])->name('api-docs');
});

// API for AI detection (called by JS frontend)
Route::post('/api/detect', [DetectController::class, 'detect'])->name('api.detect');

// API detail lokasi resmi DLH DKI Jakarta (alamat, kontak, kurs sampah)
Route::get('/api/lokasi/dlh-detail/{externalId}', [LocationController::class, 'detailDlh'])->name('api.lokasi.detail');
