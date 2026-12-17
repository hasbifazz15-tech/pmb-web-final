
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\MahasiswaRegisterController;
use App\Http\Controllers\MahasiswaPendaftaranController;

// Registrasi mahasiswa
Route::middleware('guest')->group(function () {
    Route::get('/daftar', [MahasiswaRegisterController::class, 'create'])
        ->name('mahasiswa.register');

    Route::post('/daftar', [MahasiswaRegisterController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('mahasiswa.register.store');
});

// Area login
Route::middleware('auth')->group(function () {

    // Dashboard pendaftaran mahasiswa
    Route::get('/pendaftaran-saya', [MahasiswaPendaftaranController::class, 'index'])
        ->name('mahasiswa.pendaftaran');

    // Formulir pendaftaran mahasiswa
    Route::get('/pendaftaran-saya/edit', [MahasiswaPendaftaranController::class, 'edit'])
        ->name('mahasiswa.pendaftaran.edit');

    Route::put('/pendaftaran-saya', [MahasiswaPendaftaranController::class, 'update'])
        ->name('mahasiswa.pendaftaran.update');

    // Fitur mahasiswa lama
    Route::get('/mahasiswa/photo/{photo}', [MahasiswaController::class, 'photo'])
        ->where('photo', '.*')
        ->name('mahasiswa.photo');

    Route::get('/setup-import', [MahasiswaController::class, 'setup'])
        ->name('mahasiswa.setup');

    Route::post('/mahasiswa/import', [MahasiswaController::class, 'import'])
        ->name('mahasiswa.import');

    Route::middleware('excel.imported')->group(function () {
        Route::get('/', [MahasiswaController::class, 'dashboard'])->name('dashboard');
        Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
        Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])->name('mahasiswa.create');
        Route::post('/mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
        Route::get('/mahasiswa/edit', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit');
        Route::put('/mahasiswa/update', [MahasiswaController::class, 'update'])->name('mahasiswa.update');
        Route::delete('/mahasiswa/delete', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');
        Route::get('/mahasiswa/export', [MahasiswaController::class, 'export'])->name('mahasiswa.export');
    });

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
