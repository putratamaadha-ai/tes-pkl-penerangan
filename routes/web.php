<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeneranganController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/penerangan', [PeneranganController::class, 'index'])->name('penerangan.index');
Route::get('/penerangan/create', [PeneranganController::class, 'create'])->name('penerangan.create');
Route::post('/penerangan', [PeneranganController::class, 'store'])->name('penerangan.store');
Route::get('/penerangan/{id}/edit', [PeneranganController::class, 'edit'])->name('penerangan.edit');
Route::put('/penerangan/{id}', [PeneranganController::class, 'update'])->name('penerangan.update');
Route::delete('/penerangan/{id}', [PeneranganController::class, 'destroy'])->name('penerangan.destroy');