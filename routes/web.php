<?php

use App\Http\Controllers\ItemController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

// Logika Rute Beranda: Mengarahkan alamat utama domain website langsung ke fungsi index milik ItemController
Route::get('/', [ItemController::class, 'index'])->name('dashboard');

// Logika Rute Resource Barang: Otomatis mendaftarkan sekumpulan jalur URL CRUD untuk entitas items
// Menggunakan instruksi except(['index']) karena tautan halaman index barang sudah dikendalikan secara manual oleh rute beranda utama di atas
Route::resource('items', ItemController::class)->except(['index']);

// Logika Rute Resource Kategori: Otomatis melahirkan paket rute lengkap (index, create, store, edit, update, destroy) untuk pengelolaan kategori
Route::resource('categories', CategoryController::class);

// Logika Rute Statis Bantuan: Membuka berkas tampilan panduan bantuan operasional staf toko beserta tampilan informasi detail biodata ujian mahasiswa
Route::get('/bantuan', function () {
    return view('bantuan');
})->name('bantuan');