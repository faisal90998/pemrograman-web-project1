<?php

use App\Http\Controllers\PortofolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortofolioController::class, 'beranda'])->name('beranda');
Route::get('/tentang', [PortofolioController::class, 'tentang'])->name('tentang');
Route::get('/pendidikan', [PortofolioController::class, 'pendidikan'])->name('pendidikan');
Route::get('/keahlian', [PortofolioController::class, 'keahlian'])->name('keahlian');
Route::get('/projek', [PortofolioController::class, 'projek'])->name('projek');
Route::redirect('/portofolio', '/projek');
Route::get('/kontak', [PortofolioController::class, 'kontak'])->name('kontak');
Route::get('/pesan', [PortofolioController::class, 'pesan'])->name('pesan');
Route::post('/pesan', [PortofolioController::class, 'kirimPesan'])->name('pesan.kirim');