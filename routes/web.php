<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// index adalah method di mahasiswaController
Route::get('/mahasiswa', [App\Http\Controllers\mahasiswaController::class, 'index']);
Route::get('/mahasiswa/create', [App\Http\Controllers\mahasiswaController::class, 'create']);
Route::post('/mahasiswa', [App\Http\Controllers\mahasiswaController::class, 'store']);
Route::get('/mahasiswa{id}/edit', [App\Http\Controllers\mahasiswaController::class, 'edit']);
Route::put('/mahasiswa/{id}', [App\Http\Controllers\mahasiswaController::class, 'update']);
Route::delete('/mahasiswa/{id}', [App\Http\Controllers\mahasiswaController::class, 'destroy']);
