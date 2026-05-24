<?php

use App\Http\Controllers\ProgressBmiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NutrisiDataController;
use App\Http\Controllers\ProgresesController;

Route::get('/', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Semua route di bawah ini hanya bisa diakses jika sudah login
Route::middleware(['auth'])->group(function () {
    Route::post('/nutrisi-data', [NutrisiDataController::class, 'store'])->name('nutrisi.store');

    Route::get('/form-nutrisi', function () {
        return view('form-nutrisi');
    })->name('form-nutrisi'); 


    Route::get('/progress', [ProgressBmiController::class, 'index'])->name('progress.index');

});


