<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MahasiswaApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('mahasiswa')->group(function () {
    // Terbuka agar aplikasi mobile bisa mengecek status file & upload impor pertama kali
    Route::get('/files', [MahasiswaApiController::class, 'files']);
    Route::post('/import', [MahasiswaApiController::class, 'import']);

    // Terkunci sampai minimal 1 file Excel diimpor (mengembalikan HTTP 428 jika belum)
    Route::middleware('excel.imported')->group(function () {
        Route::get('/', [MahasiswaApiController::class, 'index']);
        Route::post('/', [MahasiswaApiController::class, 'store']);
        Route::get('/export', [MahasiswaApiController::class, 'export']);
    });
});