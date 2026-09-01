<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\KunjunganController;


/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    return view('home');

})->name('home');


/*
|--------------------------------------------------------------------------
| FORM KUNJUNGAN
|--------------------------------------------------------------------------
*/

Route::post('/kunjungan', [KunjunganController::class, 'store'])
    ->name('kunjungan.store');


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {

    return view('auth.login');

})->name('login');


Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('admin')
    ->group(function () {


        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [KunjunganController::class, 'dashboard'])
            ->name('admin.dashboard');


        /*
        |--------------------------------------------------------------------------
        | DATA KUNJUNGAN
        |--------------------------------------------------------------------------
        */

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


        /*
        |--------------------------------------------------------------------------
        | ARSIP KUNJUNGAN
        |--------------------------------------------------------------------------
        */

        Route::get('/arsip-kunjungan', [KunjunganController::class, 'arsip'])
            ->name('admin.arsip.index');

    });