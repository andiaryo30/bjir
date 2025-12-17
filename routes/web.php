<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\KoordinatorController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\SertifikatController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SkripsiController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('profile.febi');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::view('/profil-febi', 'profile.febi')->name('profil.febi');

Route::middleware(['auth'])->group(function () {
    Route::resource('prodi', ProdiController::class);
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('koordinator', KoordinatorController::class)->except(['show']);
    Route::resource('staff', StaffController::class)->except(['show']);
    Route::resource('admin-users', AdminUserController::class)->except(['show']);

    Route::get('/admin/skripsi', [SkripsiController::class, 'adminIndex'])->name('admin.skripsi.index');
    Route::get('/admin/skripsi/{skripsi}', [SkripsiController::class, 'adminShow'])->name('admin.skripsi.show');
    Route::post('/admin/skripsi/{skripsi}/approve', [SkripsiController::class, 'adminApprove'])->name('admin.skripsi.approve');
    Route::post('/admin/skripsi/{skripsi}/reject', [SkripsiController::class, 'adminReject'])->name('admin.skripsi.reject');
});

// Mahasiswa - Upload Skripsi
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::resource('skripsi', SkripsiController::class);
    Route::get('/referensi/skripsi', [SkripsiController::class, 'referensi'])->name('skripsi.referensi');
});

// Koordinator (role prodi)
Route::middleware(['auth', 'role:prodi'])->group(function () {
    Route::get('/koordinator/skripsi', [SkripsiController::class, 'verifikasiIndex'])
        ->name('koordinator.skripsi.index');
    Route::get('/koordinator/skripsi/{skripsi}', [SkripsiController::class, 'verifikasiShow'])
        ->name('koordinator.skripsi.show');
    Route::post('/koordinator/skripsi/{skripsi}/approve', [SkripsiController::class, 'approve'])
        ->name('koordinator.skripsi.approve');
    Route::post('/koordinator/skripsi/{skripsi}/reject', [SkripsiController::class, 'reject'])
        ->name('koordinator.skripsi.reject');
});

// Staff Perpustakaan
Route::middleware(['auth', 'role:staffperpus'])->group(function () {
    Route::get('/staff-perpus/skripsi', [SkripsiController::class, 'perpustakaanIndex'])
        ->name('perpus.skripsi.index');
    Route::get('/staff-perpus/skripsi/{skripsi}', [SkripsiController::class, 'perpustakaanShow'])
        ->name('perpus.skripsi.show');
});

require __DIR__.'/auth.php';
