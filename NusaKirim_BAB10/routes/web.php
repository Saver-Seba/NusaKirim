<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JalurController;
use App\Http\Controllers\PengirimanController;
use App\Http\Controllers\WelcomeController;

// Halaman publik
Route::get('/', [WelcomeController::class, 'index'])->name('home');
Route::post('/pesan', [WelcomeController::class, 'buatPengiriman'])->name('buat.pengiriman');

// CRUD Jalur (dari BAB 9)
Route::get('/jalur',               [JalurController::class, 'index'])->name('jalur.index');
Route::get('/jalur/tambah',        [JalurController::class, 'create'])->name('jalur.create');
Route::post('/jalur/store',        [JalurController::class, 'store'])->name('jalur.store');
Route::get('/jalur/edit/{id}',     [JalurController::class, 'edit'])->name('jalur.edit');
Route::post('/jalur/update/{id}',  [JalurController::class, 'update'])->name('jalur.update');
Route::get('/jalur/hapus/{id}',    [JalurController::class, 'delete'])->name('jalur.delete');
Route::get('/jalur/destroy/{id}',  [JalurController::class, 'destroy'])->name('jalur.destroy');

// CRUD Pengiriman + Cetak PDF
Route::get('/pengiriman',               [PengirimanController::class, 'index'])->name('pengiriman.index');
Route::get('/pengiriman/tambah',        [PengirimanController::class, 'create'])->name('pengiriman.create');
Route::post('/pengiriman/store',        [PengirimanController::class, 'store'])->name('pengiriman.store');
Route::get('/pengiriman/edit/{id}',     [PengirimanController::class, 'edit'])->name('pengiriman.edit');
Route::post('/pengiriman/update/{id}',  [PengirimanController::class, 'update'])->name('pengiriman.update');
Route::get('/pengiriman/hapus/{id}',    [PengirimanController::class, 'delete'])->name('pengiriman.delete');
Route::get('/pengiriman/destroy/{id}',  [PengirimanController::class, 'destroy'])->name('pengiriman.destroy');
Route::get('/pengiriman/cetak',         [PengirimanController::class, 'cetak'])->name('pengiriman.cetak');
