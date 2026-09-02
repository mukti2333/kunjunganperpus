<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ProfileController;


Route::get('/', function () {

    return view('home');

})->name('home');


Route::post('/kunjungan', [KunjunganController::class, 'store'])
    ->name('kunjungan.store');


Route::get('/login', function () {

    return view('auth.login');

})->name('login');


Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');


Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');


Route::middleware('auth')
    ->prefix('admin')
    ->group(function () {

        Route::get('/dashboard', [KunjunganController::class, 'dashboard'])
            ->name('admin.dashboard');


        Route::get('/kunjungan', [KunjunganController::class, 'index'])
            ->name('admin.kunjungan.index');


        Route::get('/kunjungan/create', [KunjunganController::class, 'create'])
            ->name('admin.kunjungan.create');


        Route::post('/kunjungan', [KunjunganController::class, 'store'])
            ->name('admin.kunjungan.store');


        Route::get('/kunjungan/{id}', [KunjunganController::class, 'show'])
            ->name('admin.kunjungan.show');


        Route::delete('/kunjungan/{id}', [KunjunganController::class, 'destroy'])
            ->name('admin.kunjungan.destroy');


        Route::get('/arsip-kunjungan', [KunjunganController::class, 'arsip'])
            ->name('admin.arsip.index');


        Route::get('/arsip-kunjungan/{tahun}/{bulan}', [KunjunganController::class, 'arsipShow'])
            ->name('admin.arsip.show');


        Route::get('/arsip-kunjungan/{tahun}/{bulan}/daftar', [KunjunganController::class, 'arsipDaftar'])
            ->name('admin.arsip.daftar');


        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('admin.profile.edit');


        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('admin.profile.update');

    });