<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('welcome');
});

// Route resource untuk CRUD Mahasiswa lengkap
Route::resource('mahasiswa', MahasiswaController::class);
