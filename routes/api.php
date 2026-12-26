<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BahanPembersihApiController;
use App\Http\Controllers\Api\PelangganApiController;
use App\Http\Controllers\Api\MesinCuciApiController;
use App\Http\Controllers\Api\SupplierApiController;
use App\Http\Controllers\Api\PesananApiController;

// API untuk setiap modul
Route::get('/bahan-pembersih', [BahanPembersihApiController::class, 'index']);
Route::get('/bahan-pembersih/{id}', [BahanPembersihApiController::class, 'show']);
Route::post('/bahan-pembersih', [BahanPembersihApiController::class, 'store']);
Route::put('/bahan-pembersih/{id}', [BahanPembersihApiController::class, 'update']);
Route::delete('/bahan-pembersih/{id}', [BahanPembersihApiController::class, 'destroy']);

Route::get('/pelanggan', [PelangganApiController::class, 'index']);
Route::post('/pelanggan', [PelangganApiController::class, 'store']);
Route::get('/pelanggan/{id}', [PelangganApiController::class, 'show']);
Route::put('/pelanggan/{id}', [PelangganApiController::class, 'update']);
Route::delete('/pelanggan/{id}', [PelangganApiController::class, 'destroy']);

Route::get('/mesin-cuci', [MesinCuciApiController::class, 'index']);
Route::post('/mesin-cuci', [MesinCuciApiController::class, 'store']);
Route::get('/mesin-cuci/{id}', [MesinCuciApiController::class, 'show']);
Route::put('/mesin-cuci/{id}', [MesinCuciApiController::class, 'update']);
Route::delete('/mesin-cuci/{id}', [MesinCuciApiController::class, 'destroy']);

Route::get('/supplier', [SupplierApiController::class, 'index']);
Route::post('/supplier', [SupplierApiController::class, 'store']);
Route::get('/supplier/{id}', [SupplierApiController::class, 'show']);
Route::put('/supplier/{id}', [SupplierApiController::class, 'update']);
Route::delete('/supplier/{id}', [SupplierApiController::class, 'destroy']);

Route::get('/pesanan', [PesananApiController::class, 'index']);
Route::post('/pesanan', [PesananApiController::class, 'store']);
Route::get('/pesanan/{id}', [PesananApiController::class, 'show']);
Route::put('/pesanan/{id}', [PesananApiController::class, 'update']);
Route::delete('/pesanan/{id}', [PesananApiController::class, 'destroy']);