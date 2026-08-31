<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\KunjunganController;


// LOGIN

Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');


// LOGOUT

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');


// ADMIN

Route::middleware('auth')->prefix('admin')->group(function () {

    // Dashboard

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');


    // Data Kunjungan

    Route::get('/kunjungan', [KunjunganController::class, 'index'])
        ->name('admin.kunjungan.index');


    // Tambah Kunjungan

    Route::get('/kunjungan/create', [KunjunganController::class, 'create'])
        ->name('admin.kunjungan.create');


    // Simpan Kunjungan

    Route::post('/kunjungan', [KunjunganController::class, 'store'])
        ->name('admin.kunjungan.store');


    // Detail Kunjungan

    Route::get('/kunjungan/{id}', [KunjunganController::class, 'show'])
        ->name('admin.kunjungan.show');


    // Hapus Kunjungan

    Route::delete('/kunjungan/{id}', [KunjunganController::class, 'destroy'])
        ->name('admin.kunjungan.destroy');


    // Arsip Kunjungan

    Route::get('/arsip-kunjungan', [KunjunganController::class, 'arsip'])
        ->name('admin.arsip.index');

});