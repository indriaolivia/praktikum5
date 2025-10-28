<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DaftarTamuController;
use App\Http\Controllers\MahasiswaController;

Route::get('/form', [MahasiswaController::class, 'form']);
Route::post('/simpan', [MahasiswaController::class, 'simpan']);
Route::get('/daftar-mahasiswa', [MahasiswaController::class, 'daftar']);

Route::get('/tamu/form', [DaftarTamuController::class, 'form'])->name('tamu.form');
Route::post('/tamu/simpan', [DaftarTamuController::class, 'simpan'])->name('tamu.simpan');
Route::get('/tamu', [DaftarTamuController::class, 'daftar'])->name('tamu.daftar');

