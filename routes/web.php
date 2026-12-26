<?php

use App\Http\Controllers\MesinCuciController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin dan Karyawan: boleh lihat daftar
Route::middleware(['auth', 'role:admin,karyawan'])->group(function () {
    Route::get('/mesincuci', [MesinCuciController::class, 'index'])->name('mesincuci.index');
});

// Khusus Admin: tambah, edit, hapus
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/mesincuci/create', [MesinCuciController::class, 'create'])->name('mesincuci.create');
    Route::post('/mesincuci', [MesinCuciController::class, 'store'])->name('mesincuci.store');
    Route::get('/mesincuci/{id}/edit', [MesinCuciController::class, 'edit'])->name('mesincuci.edit');
    Route::put('/mesincuci/{id}', [MesinCuciController::class, 'update'])->name('mesincuci.update');
    Route::delete('/mesincuci/{id}', [MesinCuciController::class, 'destroy'])->name('mesincuci.destroy');
});

require __DIR__.'/auth.php';