<?php

use App\Http\Controllers\SejarahController;
use Illuminate\Support\Facades\Route;

// Halaman Home Sejarah Perkeretaapian
Route::get('Sejarah-Perkeretaapian', [SejarahController::class, 'index'])->name('sejarah.index');

// Halaman Detail Informasi Stasiun Bersejarah
Route::get('/stasiun/{id}', [SejarahController::class, 'showStation'])->name('sejarah.stasiun.show');
