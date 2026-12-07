<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JalurController;

Route::get('/', function () {
    return view('welcome');
});

// Rute CRUD Jalur Pengiriman
Route::get('/jalur',                   [JalurController::class, 'index'])->name('jalur.index');
Route::get('/jalur/tambah',            [JalurController::class, 'create'])->name('jalur.create');
Route::post('/jalur/store',            [JalurController::class, 'store'])->name('jalur.store');
Route::get('/jalur/edit/{id}',         [JalurController::class, 'edit'])->name('jalur.edit');
Route::post('/jalur/update/{id}',      [JalurController::class, 'update'])->name('jalur.update');
Route::get('/jalur/hapus/{id}',        [JalurController::class, 'delete'])->name('jalur.delete');
Route::get('/jalur/destroy/{id}',      [JalurController::class, 'destroy'])->name('jalur.destroy');
