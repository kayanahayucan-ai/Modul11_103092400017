<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MahasiswaController::class, 'index']);
Route::post('/simpan', [MahasiswaController::class, 'store']);
Route::get('/tampil', [MahasiswaController::class, 'tampil']);