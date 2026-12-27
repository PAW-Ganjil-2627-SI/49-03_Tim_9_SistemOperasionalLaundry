<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;



Route::get('/', [PelangganController::class, 'menu'])->name('menu');
Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
Route::get('/pelanggan/tambah', [PelangganController::class, 'create'])->name('pelanggan.create');
Route::post('/pelanggan/simpan', [PelangganController::class, 'store'])->name('pelanggan.store');
Route::get('/pelanggan/edit/{id}', [PelangganController::class, 'edit'])->name('pelanggan.edit');
Route::post('/pelanggan/update', [PelangganController::class, 'update'])->name('pelanggan.update');
Route::get('/pelanggan/hapus/{id}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');
