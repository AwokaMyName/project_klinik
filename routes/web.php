<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::resource('pasien', App\Http\Controllers\PasienController::class);
Route::resource('polis', App\Http\Controllers\PoliController::class);