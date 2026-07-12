<?php

use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KomikController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;

Route::apiResource('kategori', KategoriController::class);
Route::apiResource('komik', KomikController::class);
Route::post('/peminjaman', [PeminjamanController::class, 'store']);
