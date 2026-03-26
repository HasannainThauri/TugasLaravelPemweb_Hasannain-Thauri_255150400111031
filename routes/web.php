<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', [MahasiswaController::class, 'index']);
Route::post('/simpan', [MahasiswaController::class, 'store']);
Route::post('/hapus-semua', [MahasiswaController::class, 'hapusSemua']);