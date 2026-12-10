<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

// Akses foto mahasiswa dari cache lokal (bebas middleware agar gambar selalu dimuat)
Route::get('/mahasiswa/photo/{photo}', [MahasiswaController::class, 'photo'])
    ->where('photo', '.*')
    ->name('mahasiswa.photo');

// Bebas akses untuk wajib impor awal
Route::get('/setup-import', [MahasiswaController::class, 'setup'])
    ->name('mahasiswa.setup');

Route::post('/mahasiswa/import', [MahasiswaController::class, 'import'])
    ->name('mahasiswa.import');

// Terkunci sampai minimal 1 file Excel KTM diimpor
Route::middleware('excel.imported')->group(function () {
    Route::get('/', [MahasiswaController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
        ->name('mahasiswa.index');

    Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])
        ->name('mahasiswa.create');

    Route::post('/mahasiswa', [MahasiswaController::class, 'store'])
        ->name('mahasiswa.store');

    Route::get('/mahasiswa/edit', [MahasiswaController::class, 'edit'])
        ->name('mahasiswa.edit');

    Route::put('/mahasiswa/update', [MahasiswaController::class, 'update'])
        ->name('mahasiswa.update');

    Route::delete('/mahasiswa/delete', [MahasiswaController::class, 'destroy'])
        ->name('mahasiswa.destroy');

    Route::get('/mahasiswa/export', [MahasiswaController::class, 'export'])
        ->name('mahasiswa.export');
});