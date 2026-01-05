<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KeranjangController;

Route::get('/', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/tambah', [ProdukController::class, 'create'])->name('produk.create');
Route::post('/tambah', [ProdukController::class, 'store'])->name('produk.store');
Route::get('/edit/{id}', [ProdukController::class, 'edit'])->name('produk.edit');
Route::post('/update/{id}', [ProdukController::class, 'update'])->name('produk.update');
Route::get('/hapus/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');

// 🔎 Pencarian produk
Route::get('/cari', [ProdukController::class, 'search'])->name('produk.search');

// 🛒 Keranjang
Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
Route::get('/keranjang/tambah/{id}', [KeranjangController::class, 'add'])->name('keranjang.add');
Route::get('/keranjang/hapus/{id}', [KeranjangController::class, 'remove'])->name('keranjang.remove');
Route::get('/keranjang/checkout', [KeranjangController::class, 'checkout'])->name('keranjang.checkout');
