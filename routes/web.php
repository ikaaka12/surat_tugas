<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuratTugasController;

// Jalur untuk membuka halaman tabel utama
Route::get('/', [SuratTugasController::class, 'index']);

// Jalur untuk menangani tombol cetak PDF
Route::post('/generate-pdf', [SuratTugasController::class, 'generatePDF']);