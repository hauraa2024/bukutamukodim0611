<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TamuController;
use Illuminate\Support\Facades\Route;

// Welcome page (public)
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Route untuk guest (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Route yang memerlukan login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // CRUD Buku Tamu
    Route::get('/tamu', [TamuController::class, 'index'])->name('tamu.index');
    Route::post('/tamu', [TamuController::class, 'store'])->name('tamu.store');
    Route::get('/tamu/{id}/edit', [TamuController::class, 'edit'])->name('tamu.edit');
    Route::put('/tamu/{id}', [TamuController::class, 'update'])->name('tamu.update');
    Route::delete('/tamu/{id}', [TamuController::class, 'destroy'])->name('tamu.destroy');
});