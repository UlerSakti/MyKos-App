<?php

use App\Http\Controllers\Admin\KostController;
use App\Http\Controllers\KostRecommendationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// 1. LANDING PAGE PUBLIK (Bisa diakses tanpa login: perkenalan, panduan & tutorial)
Route::get('/', function () {
    return view('landing');
})->name('landing');

// 2. ZONA USER / MAHASISWA (Wajib login & role:user)
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [KostRecommendationController::class, 'index'])->name('dashboard');
    Route::post('/simpan-riwayat', [KostRecommendationController::class, 'saveHistory'])->name('history.store');
});

// 3. ZONA ADMIN (Wajib login & role:admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [KostRecommendationController::class, 'adminDashboard'])->name('dashboard');
// CRUD Data Kos saja
    Route::post('/kosts', [KostController::class, 'store'])->name('kosts.store');
    Route::put('/kosts/{kost}', [KostController::class, 'update'])->name('kosts.update');
    Route::delete('/kosts/{kost}', [KostController::class, 'destroy'])->name('kosts.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
