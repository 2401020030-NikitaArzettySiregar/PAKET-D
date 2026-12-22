<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PermintaanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/permintaan');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/permintaan', [PermintaanController::class, 'index'])->name('permintaan.index');
    Route::get('/permintaan/create', [PermintaanController::class, 'create'])->name('permintaan.create');
    Route::post('/permintaan', [PermintaanController::class, 'store'])->name('permintaan.store');
    Route::get('/permintaan/{permintaan}', [PermintaanController::class, 'show'])->name('permintaan.show');
    Route::patch('/permintaan/{permintaan}/putuskan', [PermintaanController::class, 'putuskan'])->name('permintaan.putuskan');
    Route::patch('/permintaan/{permintaan}/batal', [PermintaanController::class, 'batal'])->name('permintaan.batal');
});